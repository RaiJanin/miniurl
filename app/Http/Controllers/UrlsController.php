<?php

namespace App\Http\Controllers;

use App\Http\Resources\UrlCollection;
use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UrlsController extends Controller
{
    public function showUrls(Request $request)
    {
        $query = Url::query();

        if ($request->has('find') && !empty($request->find)) {
            $search = $request->find;
            $query->where('link_name', 'like', "%{$search}%")
                ->orWhere('long_url', 'like', "%{$search}%")
                ->orWhere('short_code', 'like', "%{$search}%");
        }
        
        $urls = $query->orderBy('id', 'DESC')->paginate(8);

        return new UrlCollection($urls);
    }

    public function createShortCode(Request $request)
    {
    
        $validator = Validator::make($request->all(), [
            'longUrl' => 'required|url',
            'linkName' => 'nullable|string|max:255',
            'customAlias' => 'nullable|min:8|max:20'
        ]);

        if($validator->fails())
        {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->all()
            ], 422);
        }

        $url = Url::where('long_url', $request->longUrl)->first();

        if($url)
        {
            return response()->json([
                'success' => false,
                'message' => 'Url already exists',
                'reason' => 'Link name: '.$url->link_name
            ]);
        }

        if($request->filled('customAlias'))
        {
            $shortCode = $request->customAlias;

            if(Url::where('short_code', $shortCode)->exists())
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Custom alias already taken',
                    'reason' => 'Custom alias name: '.$url->shortCode
                ]);
            }
        }
        else
        {
            do 
            {
                $shortCode = Url::generateCode(8);
            }
            while(Url::where('short_code', $shortCode)->exists());
        }

        if($request->input('linkName'))
        {
            $linkName = $request->linkName;
        }
        else
        {
            $linkName = str_replace('www.', '', parse_url($request->longUrl, PHP_URL_HOST));
        }

        Url::create([
            'long_url' => $request->longUrl,
            'link_name' => $linkName,
            'short_code' => $shortCode,
            'clicks' => 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Short URL Created Successfully',
        ]);
    }

    public function redirectToOrig($code)
    {
        $url = Url::where('short_code', $code)->first();

        if(!$url)
        {
            abort(404);
        }

        $url->increment('clicks');
        return redirect()->away($url->long_url);
    }

    public function deleteUrl($code) {
        Url::where('short_code', $code)->delete();

        return response()->json([
            'success' => true,
            'message' => 'URL deleted successfully'
        ]);
    }
}
