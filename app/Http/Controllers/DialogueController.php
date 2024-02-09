<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use DB;
use Auth;
use Str;

use App\Models\User\User;
use App\Models\Dialogue\Dialogue;

class DialogueController extends Controller
{
    /**
     * Returns next dialogue in sequence 
     */
    public function getText(Request $request)
    {
        $id = $request->input('id');
        if(!$id) {
            abort(404);
        }
        $dialogue = Dialogue::find($id);

        $responses = [];

        foreach($dialogue->children as $child) {
            $responses[] = [
                'id'       => $child->id,
                'name'     => $child->dialogue_name ?? Str::limit($child->dialogue, 25, $end='...'),
                'dialogue' => $child->dialogue,
            ];
        }

        // Linked dialogues are entire trees of dialogue
        foreach($dialogue->links as $link) {
            $responses[] = [
                'id'       => $link->child->id,
                'dialogue' => $link->child->dialogue,
            ];
        }

        // if $dialogue->dialogue contains {Username} then replace it with the current user's username
        if(Auth::check()) {
            $dialogue->dialogue = str_replace('{Username}', Auth::user()->name, $dialogue->dialogue);
        }
        else $dialogue->dialogue = str_replace('{Username}', 'You', $dialogue->dialogue);

        // check if the root dialogue has a view limit
        if($dialogue->topParent()->view_limit && !$request->input('staff')) {
            // check if the user has already viewed the dialogue
            if(!Auth::check()) {
                abort(404);
            }
            $userDialogue = Auth::user()->dialogues()->where('dialogue_id', $dialogue->root->id)->first();
            if($userDialogue) {
                if($userDialogue->view_count >= $dialogue->root->view_limit) {
                    abort(404);
                }
                else {
                    $userDialogue->view_count++;
                    $userDialogue->save();
                }
            }
            // if the user hasn't viewed the dialogue, increment the view count
            else {
                $userDialogue = Auth::user()->dialogues()->create([
                    'dialogue_id' => $dialogue->root->id,
                    'view_count' => 1,
                ]);
            }
            // if the current dialogue is the root dialogue, simply warn the user that continueing will increment the view count
            if($dialogue->topParent()->id == $dialogue->id)
            {
                return response()->json([
                    'image' => $dialogue->image ? '<img src="'.$dialogue->image.'" class="img-fluid">' : null,
                    'name' => $dialogue->displayName ?? ' ',
                    'text' => $dialogue->dialogue,
                    'responses' => $responses,
                    'img_url' => $dialogue->img_url ? '<img src="'.$dialogue->img_url.'" class="img-fluid mx-auto">' : null,
                    'view_limit' => $dialogue->view_limit,
                ]);
            }
        }

        return response()->json([
            'image' => $dialogue->image ? '<img src="'.$dialogue->image.'" class="img-fluid">' : null,
            'name' => $dialogue->displayName ?? ' ',
            'text' => $dialogue->dialogue,
            'responses' => $responses,
            'img_url' => $dialogue->img_url ? '<img src="'.$dialogue->img_url.'" class="img-fluid mx-auto">' : null,
        ]);
    }
}
