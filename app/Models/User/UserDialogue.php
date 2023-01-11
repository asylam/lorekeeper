<?php

namespace App\Models\User;

use App\Models\Model;

class UserDialogue extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'dialogue_id', 'view_count', 'completed',
    ];

    /**
     * Whether the model contains timestamps to be saved and updated.
     *
     * @var string
     */
    public $timestamps = true;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_dialogues';

    /**********************************************************************************************
    
        RELATIONS

    **********************************************************************************************/

    /**
     * Get the user who owns the stack.
     */
    public function user() 
    {
        return $this->belongsTo('App\Models\User\User');
    }

    /**
     * Get the dialogue associated with this dialogue info.
     */
    public function dialogue() 
    {
        return $this->belongsTo('App\Models\Dialogue\Dialogue');
    }
}
