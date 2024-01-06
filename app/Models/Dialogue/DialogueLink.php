<?php

namespace App\Models\Dialogue;

use Auth;
use App\Models\Model;

class DialogueLink extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'parent_id', 'child_id'
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'dialogue_links';

    /**
     * Whether the model contains timestamps to be saved and updated.
     *
     * @var string
     */
    public $timestamps = false;


    /**********************************************************************************************

        RELATIONS

    **********************************************************************************************/

    /**
     * Get the parent dialogue
     */
    public function parent()
    {
        return $this->belongsTo('App\Models\Dialogue', 'parent_id');
    }

    /**
     * Get the child dialogue
     */
    public function child()
    {
        return $this->belongsTo('App\Models\Dialogue', 'child_id');
    }
}
