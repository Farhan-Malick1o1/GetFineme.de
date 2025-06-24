<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class UserInstruction extends Model
{
    use HasFactory;
     //relationship with instruction
     public function instruction_info(){
        return $this->hasOne(Instruction::class, 'id','instruction_id');
    }
   
}
