<?php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PostsExport;

class ModeratorController extends Controller
{
    public function index()
    {
        return view('moderator.index');
    }

    public function export(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:users,name',
        ]);

        $user = User::where('name', $request->username)->first();
        return Excel::download(new PostsExport($user->id), 'posts_' . $user->name . '.xlsx');
    }
}
