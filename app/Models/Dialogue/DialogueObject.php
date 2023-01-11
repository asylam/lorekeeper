<?php

namespace App\Models\Dialogue;

use Config;
use App\Models\Model;

class DialogueObject extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'dialogue_id', 'object_type', 'object_id', 'quantity', 'type'
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'dialogue_rewards';
    
    /**
     * Validation rules for creation.
     *
     * @var array
     */
    public static $createRules = [
        'object_type' => 'required',
        'object_id' => 'required',
        'quantity' => 'required|integer|min:1',
    ];
    
    /**
     * Validation rules for updating.
     *
     * @var array
     */
    public static $updateRules = [
        'object_type' => 'required',
        'object_id' => 'required',
        'quantity' => 'required|integer|min:1',
    ];

    /**********************************************************************************************
    
        RELATIONS

    **********************************************************************************************/
    
    /**
     * Get the reward attached to the prompt reward.
     */
    public function object() 
    {
        switch ($this->object_type)
        {
            case 'Item':
                return $this->belongsTo('App\Models\Item\Item', 'object_id');
                break;
            case 'Currency':
                return $this->belongsTo('App\Models\Currency\Currency', 'object_id');
                break;
            case 'LootTable':
                return $this->belongsTo('App\Models\Loot\LootTable', 'object_id');
                break;
            case 'Raffle':
                return $this->belongsTo('App\Models\Raffle\Raffle', 'object_id');
                break;
        }
        return null;
    }
}
