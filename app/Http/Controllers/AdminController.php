<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\UrlCollection;
use App\Models\Url;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function seeAllUrls() {
        $urls = Url::orderBy('uuid', 'DESC')->paginate(15);

        return new UrlCollection($urls);
    }

    public function deleteAfter7Days() {
        $affectedRows = Url::where('created_at', '<', now()->subDays(7))->delete();

        if($affectedRows == 0)
        {
            return response()->json([
                'success' => false,
                'message' => 'No URLs Deleted',
                'deletedRows' => $affectedRows,
            ]);

        }
        return response()->json([
            'success' => true,
            'message' => 'Old URLs Deleted',
            'deletedRows' => $affectedRows,
        ]);
    }
}
