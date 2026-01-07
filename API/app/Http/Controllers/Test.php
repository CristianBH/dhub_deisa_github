<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Http\Requests;
use GuzzleHttp;

// $data_r= array(
//     "Id_UNIDAD_DE_NEGOCIO" => $valor->id_api,
//     "llave" => $llave
// );

// $client = new GuzzleHttp\Client();
// $response = $client->request('GET', env('API_ENDPOINT').$modulo.$metodo, [
//     'headers' => [
//         'Content-Type' => env('API_CONTENT_TYPE'),
//         'Authorization'=> env('API_AUTHORIZATION')
//     ],
//     'query' => $data_r
// ]);
// $body = $response->getBody();




/******************** */
class Test extends Controller
{
    public function sincroTest(Request $request){

        $client = new GuzzleHttp\Client();
        $response = $client->request('GET', 'https://edicloud.ddns.net/api/desistidos/getdesistidos',[
            'headers' => [
                'Content-Type' => env('API_CONTENT_TYPE'),
                'Authorization'=> env('API_AUTHORIZATION'),
                'x-api-key'=> '8dc34822cfe8d0deb7b266a0336c7a35'
            ],
            'query' => array(
                "apiKey" => '8dc34822cfe8d0deb7b266a0336c7a35'
            )
        ]);

        $unidades_mobysuite = json_decode($response->getBody(), JSON_OBJECT_AS_ARRAY);                        

        foreach($unidades_mobysuite as $clave2 => $valor2){
            echo $valor2['depto'].' // '.$valor2['codProy'];
            echo '<br>------<br>';
        }
    }
}
?>