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
        $hasUrls = false;

        if($request->session()->has('uuid'))
        {
            $query->where('uuid', $request->session()->get('uuid'));
            $hasUrls = Url::where('uuid', $request->session()->get('uuid'))->exists();
        }
        else
        {
            $hasUrls = Url::exists();
        }

        if ($request->has('find') && !empty($request->find)) {
            $search = $request->find;
            $query->where(function ($qu) use ($search) {
                $qu->where('link_name', 'like', "%{$search}%")
                ->orWhere('long_url', 'like', "%{$search}%")
                ->orWhere('short_code', 'like', "%{$search}%");
            });
        }

        $urls = $query->orderBy('id', 'DESC')->paginate(8);

        return (new UrlCollection($urls))->additional([
            'hasUrls' => $hasUrls,
        ]);
    }

    public function createShortCode(Request $request)
    {
        $session = $request->session()->get('uuid');

        $validator = Validator::make($request->all(), [
            'longUrl' => 'required|url',
            'linkName' => 'nullable|string|max:255',
            'customAlias' => 'nullable|string|max:20|min:8'
        ]);

        if($validator->fails())
        {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->all()
            ], 422);
        }

        $url = Url::where('long_url', $request->longUrl)
                    ->where('uuid', $session)
                    ->first();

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
            $verifyCode = Url::where('short_code', $shortCode)
                                ->where('uuid', $session)
                                ->first();

            if($verifyCode)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Custom alias already taken',
                    'reason' => 'Custom alias name: '.$verifyCode->short_code
                ]);
            }
        }
        else
        {
            do 
            {
                $shortCode = Url::generateCode(6);
            }
            while(Url::where('short_code', $shortCode)->where('uuid', $session)->exists());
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
            'uuid' => $session,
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
            return view('pages.error-V2');
        }

        $url->increment('clicks');
        if($url->clicks == 1)
        {
            return view('pages.timer')->with('going_to_link', $url->long_url);
        }
        else
        {
            return redirect()->away($url->long_url);
        }
    }

    public function deleteUrl($code) {
        Url::where('short_code', $code)->delete();

        return response()->json([
            'success' => true,
            'message' => 'URL deleted successfully'
        ]);
    }
}
