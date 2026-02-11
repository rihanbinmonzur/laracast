<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

   class Job extends Model {

    // public static function all()
    // {
    //     return [
    //             [  // this are nested array
    //                 'id'  => 1,
    //                 'title' => 'director',
    //                 'salary'=> '$50000'
    //             ],
    //             [
    //                 'id'    => 2,
    //                 'title'=> 'programmer',
    //                 'salary'=>'$10000'
    //             ],
    //             [
    //                 'id' => 3,
    //                 'title'=>'teacher',
    //                 'salary'=>'25000',
    //             ],
    //     ];
    // }
    //    public static function find(int $id):array
    //    {
    //        $job = Arr::first(static::all(), fn($job) => $job['id'] == $id );
    //                 if(! $job){
    //                     abort(404);
    //                 }
    //                 return $job;
    //           }
}
?>