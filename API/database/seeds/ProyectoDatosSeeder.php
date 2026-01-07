<?php

use Illuminate\Database\Seeder;

class ProyectoDatosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lista_registro = array();
        $lista_registro[] = (object) array('id'=>1,'id_proyecto'=>7,'superficie_app'=>77.94,'tipologia'=>'3D/2B KA','orientacion'=>'N','piso'=>1,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>2,'id_proyecto'=>7,'superficie_app'=>64.03,'tipologia'=>'2D/2B KC','orientacion'=>'N','piso'=>2,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>3,'id_proyecto'=>7,'superficie_app'=>53.39,'tipologia'=>'2D/2B 2S','orientacion'=>'N','piso'=>3,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>4,'id_proyecto'=>7,'superficie_app'=>46.10,'tipologia'=>'1,5D/2B 2S','orientacion'=>'N','piso'=>4,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>5,'id_proyecto'=>7,'superficie_app'=>64.03,'tipologia'=>'2D/2B KC','orientacion'=>'N','piso'=>5,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>6,'id_proyecto'=>7,'superficie_app'=>77.94,'tipologia'=>'3D/2B KA','orientacion'=>'N','piso'=>6,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>7,'id_proyecto'=>7,'superficie_app'=>50.43,'tipologia'=>'2D/2B KA SA','orientacion'=>'O','piso'=>7,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>8,'id_proyecto'=>7,'superficie_app'=>54.69,'tipologia'=>'2D/2B 2S','orientacion'=>'O','piso'=>8,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>9,'id_proyecto'=>7,'superficie_app'=>66.71,'tipologia'=>'2D/2B KC','orientacion'=>'P INT','piso'=>9,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>10,'id_proyecto'=>7,'superficie_app'=>35.59,'tipologia'=>'1D/1B','orientacion'=>'S','piso'=>10,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>11,'id_proyecto'=>7,'superficie_app'=>64.03,'tipologia'=>'2D/2B KC','orientacion'=>'S','piso'=>11,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>12,'id_proyecto'=>7,'superficie_app'=>53.38,'tipologia'=>'2D/2B 2S','orientacion'=>'S','piso'=>12,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>13,'id_proyecto'=>7,'superficie_app'=>35.59,'tipologia'=>'1D/1B','orientacion'=>'S','piso'=>13,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>14,'id_proyecto'=>7,'superficie_app'=>66.71,'tipologia'=>'2D/2B KC','orientacion'=>'O INT','piso'=>14,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>15,'id_proyecto'=>7,'superficie_app'=>54.69,'tipologia'=>'2D/2B 2S','orientacion'=>'P','piso'=>15,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>16,'id_proyecto'=>7,'superficie_app'=>51.35,'tipologia'=>'2D/2B KA','orientacion'=>'P','piso'=>16,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>17,'id_proyecto'=>17,'superficie_app'=>46.79,'tipologia'=>'1,5D/2B','orientacion'=>'P','piso'=>1,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>18,'id_proyecto'=>17,'superficie_app'=>36.18,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>2,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>19,'id_proyecto'=>17,'superficie_app'=>35.77,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>3,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>20,'id_proyecto'=>17,'superficie_app'=>45.64,'tipologia'=>'1,5D/2B','orientacion'=>'P','piso'=>4,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>21,'id_proyecto'=>17,'superficie_app'=>49.66,'tipologia'=>'2D/2B','orientacion'=>'O INT','piso'=>5,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>22,'id_proyecto'=>17,'superficie_app'=>51.83,'tipologia'=>'2D/2B 2S','orientacion'=>'P','piso'=>6,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>23,'id_proyecto'=>17,'superficie_app'=>49.69,'tipologia'=>'2D/2B','orientacion'=>'O INT','piso'=>7,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>24,'id_proyecto'=>17,'superficie_app'=>61.05,'tipologia'=>'2D/2B','orientacion'=>'L PON','piso'=>8,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>25,'id_proyecto'=>17,'superficie_app'=>27.24,'tipologia'=>'STUDIO','orientacion'=>'STUDIO ORI','piso'=>9,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>26,'id_proyecto'=>17,'superficie_app'=>34.02,'tipologia'=>'1D/1B','orientacion'=>'S PON','piso'=>10,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>27,'id_proyecto'=>17,'superficie_app'=>44.01,'tipologia'=>'1,5D/2B 2S','orientacion'=>'S INT','piso'=>11,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>28,'id_proyecto'=>17,'superficie_app'=>34.99,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>12,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>29,'id_proyecto'=>17,'superficie_app'=>34.99,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>13,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>30,'id_proyecto'=>17,'superficie_app'=>42.02,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>14,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>31,'id_proyecto'=>17,'superficie_app'=>33.39,'tipologia'=>'STUDIO','orientacion'=>'STUDIO PON','piso'=>15,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>32,'id_proyecto'=>17,'superficie_app'=>34.60,'tipologia'=>'2D/2B','orientacion'=>'L PON','piso'=>16,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>33,'id_proyecto'=>17,'superficie_app'=>49.69,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>17,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>34,'id_proyecto'=>17,'superficie_app'=>49.71,'tipologia'=>'2D/2B','orientacion'=>'P INT','piso'=>18,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>35,'id_proyecto'=>17,'superficie_app'=>48.66,'tipologia'=>'2D/2B','orientacion'=>'O','piso'=>19,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>36,'id_proyecto'=>17,'superficie_app'=>49.80,'tipologia'=>'2D/2B','orientacion'=>'P INT','piso'=>20,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>37,'id_proyecto'=>17,'superficie_app'=>34.82,'tipologia'=>'2D/2B 2S','orientacion'=>'O','piso'=>21,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>38,'id_proyecto'=>17,'superficie_app'=>34.64,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>22,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>39,'id_proyecto'=>17,'superficie_app'=>33.96,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>23,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>40,'id_proyecto'=>17,'superficie_app'=>33.96,'tipologia'=>'1D/1B','orientacion'=>'N INT','piso'=>24,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>41,'id_proyecto'=>17,'superficie_app'=>34.64,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>25,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>42,'id_proyecto'=>17,'superficie_app'=>34.99,'tipologia'=>'1D/1B','orientacion'=>'N INT','piso'=>26,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>43,'id_proyecto'=>17,'superficie_app'=>34.64,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>27,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>44,'id_proyecto'=>17,'superficie_app'=>34.99,'tipologia'=>'1D/1B','orientacion'=>'N INT','piso'=>28,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>45,'id_proyecto'=>17,'superficie_app'=>44.70,'tipologia'=>'1,5D/2B 2S','orientacion'=>'S INT','piso'=>29,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>46,'id_proyecto'=>17,'superficie_app'=>44.01,'tipologia'=>'1,5D/2B 2S','orientacion'=>'N INT','piso'=>30,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>47,'id_proyecto'=>17,'superficie_app'=>34.64,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>31,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>48,'id_proyecto'=>17,'superficie_app'=>33.96,'tipologia'=>'1D/1B','orientacion'=>'N INT','piso'=>32,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>49,'id_proyecto'=>17,'superficie_app'=>34.64,'tipologia'=>'1D/1B','orientacion'=>'S INT','piso'=>33,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>50,'id_proyecto'=>1,'superficie_app'=>37.26,'tipologia'=>'1D/1B 1S KA','orientacion'=>'O','piso'=>1,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>51,'id_proyecto'=>1,'superficie_app'=>37.28,'tipologia'=>'1D/1B 1S KA','orientacion'=>'P','piso'=>2,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>52,'id_proyecto'=>1,'superficie_app'=>51.97,'tipologia'=>'2D/2B 1S KA','orientacion'=>'P','piso'=>3,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>53,'id_proyecto'=>1,'superficie_app'=>55.33,'tipologia'=>'2D/2B 1S KA','orientacion'=>'N','piso'=>4,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>54,'id_proyecto'=>1,'superficie_app'=>36.16,'tipologia'=>'1D/1B 1S KA','orientacion'=>'N','piso'=>5,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>55,'id_proyecto'=>1,'superficie_app'=>36.16,'tipologia'=>'1D/1B 1S KA','orientacion'=>'N','piso'=>6,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>56,'id_proyecto'=>1,'superficie_app'=>56.24,'tipologia'=>'2D/2B 2S KA','orientacion'=>'N','piso'=>7,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>57,'id_proyecto'=>1,'superficie_app'=>37.52,'tipologia'=>'1D/1B 1S KA','orientacion'=>'N','piso'=>8,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>58,'id_proyecto'=>1,'superficie_app'=>37.52,'tipologia'=>'1D/1B 1S KA','orientacion'=>'N','piso'=>9,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>59,'id_proyecto'=>1,'superficie_app'=>70.33,'tipologia'=>'2D/2B 1S KI LOGGIA','orientacion'=>'N','piso'=>10,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>60,'id_proyecto'=>1,'superficie_app'=>44.45,'tipologia'=>'1,5D/2B 1S KA','orientacion'=>'S','piso'=>11,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>61,'id_proyecto'=>1,'superficie_app'=>36.15,'tipologia'=>'1D/1B 1S KA','orientacion'=>'S','piso'=>12,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>62,'id_proyecto'=>1,'superficie_app'=>47.14,'tipologia'=>'1D/1B 1S KA','orientacion'=>'S','piso'=>13,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>63,'id_proyecto'=>1,'superficie_app'=>47.19,'tipologia'=>'1,5D/2B 2S KA','orientacion'=>'S','piso'=>14,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>64,'id_proyecto'=>1,'superficie_app'=>54.18,'tipologia'=>'1,5D/2B 2S KA','orientacion'=>'S','piso'=>15,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>65,'id_proyecto'=>19,'superficie_app'=>35.47,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>1,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>66,'id_proyecto'=>19,'superficie_app'=>36.03,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>2,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>67,'id_proyecto'=>19,'superficie_app'=>35.73,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>3,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>68,'id_proyecto'=>19,'superficie_app'=>46.48,'tipologia'=>'1,5D/2B','orientacion'=>'O','piso'=>4,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>69,'id_proyecto'=>19,'superficie_app'=>45.94,'tipologia'=>'1,5D/2B','orientacion'=>'O','piso'=>5,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>70,'id_proyecto'=>19,'superficie_app'=>45.50,'tipologia'=>'1,5D/2B 2S','orientacion'=>'O','piso'=>6,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>71,'id_proyecto'=>19,'superficie_app'=>21.37,'tipologia'=>'ESTUDIO','orientacion'=>'O','piso'=>7,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>72,'id_proyecto'=>19,'superficie_app'=>35.49,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>8,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>73,'id_proyecto'=>19,'superficie_app'=>31.34,'tipologia'=>'ESTUDIO','orientacion'=>'O','piso'=>9,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>74,'id_proyecto'=>19,'superficie_app'=>51.17,'tipologia'=>'1,5D/2B','orientacion'=>'P','piso'=>10,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>75,'id_proyecto'=>19,'superficie_app'=>49.76,'tipologia'=>'2D/2B','orientacion'=>'P','piso'=>11,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>76,'id_proyecto'=>19,'superficie_app'=>49.65,'tipologia'=>'2D/2B','orientacion'=>'P','piso'=>12,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>77,'id_proyecto'=>19,'superficie_app'=>49.72,'tipologia'=>'2D/2B 2S','orientacion'=>'P','piso'=>13,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>78,'id_proyecto'=>19,'superficie_app'=>49.73,'tipologia'=>'2D/2B 1S','orientacion'=>'P','piso'=>14,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>79,'id_proyecto'=>19,'superficie_app'=>49.70,'tipologia'=>'2D/2B 1S','orientacion'=>'P','piso'=>15,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>80,'id_proyecto'=>19,'superficie_app'=>35.19,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>16,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>81,'id_proyecto'=>19,'superficie_app'=>35.69,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>17,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>82,'id_proyecto'=>19,'superficie_app'=>44.82,'tipologia'=>'1,5D/2B 2S','orientacion'=>'P','piso'=>18,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>83,'id_proyecto'=>19,'superficie_app'=>51.14,'tipologia'=>'2D/2B','orientacion'=>'S','piso'=>19,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>84,'id_proyecto'=>19,'superficie_app'=>60.32,'tipologia'=>'2D/2B L','orientacion'=>'S','piso'=>20,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>85,'id_proyecto'=>19,'superficie_app'=>45.99,'tipologia'=>'1,5D/2B 2S','orientacion'=>'S','piso'=>21,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>86,'id_proyecto'=>19,'superficie_app'=>45.86,'tipologia'=>'1,5D/2B 2S','orientacion'=>'N','piso'=>22,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>87,'id_proyecto'=>19,'superficie_app'=>34.94,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>23,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>88,'id_proyecto'=>16,'superficie_app'=>46.91,'tipologia'=>'2D/2B 1S','orientacion'=>'S','piso'=>1,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>89,'id_proyecto'=>16,'superficie_app'=>40.97,'tipologia'=>'1D/1B','orientacion'=>'S','piso'=>2,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>90,'id_proyecto'=>16,'superficie_app'=>43.13,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>3,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>91,'id_proyecto'=>16,'superficie_app'=>42.20,'tipologia'=>'1.5D/1B KA','orientacion'=>'N','piso'=>4,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>92,'id_proyecto'=>16,'superficie_app'=>39.85,'tipologia'=>'1.5D/1B KA','orientacion'=>'N','piso'=>5,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>93,'id_proyecto'=>16,'superficie_app'=>39.85,'tipologia'=>'1.5D/1B KA','orientacion'=>'N','piso'=>6,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>94,'id_proyecto'=>16,'superficie_app'=>43.91,'tipologia'=>'2D/2B 2S KA','orientacion'=>'N','piso'=>7,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>95,'id_proyecto'=>16,'superficie_app'=>41.70,'tipologia'=>'2D/2B 1S','orientacion'=>'S','piso'=>8,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>96,'id_proyecto'=>16,'superficie_app'=>34.04,'tipologia'=>'1D/1B','orientacion'=>'S','piso'=>9,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>97,'id_proyecto'=>16,'superficie_app'=>42.13,'tipologia'=>'1.5D/1B KA','orientacion'=>'O','piso'=>10,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>98,'id_proyecto'=>16,'superficie_app'=>42.19,'tipologia'=>'1.5D/1B KA','orientacion'=>'O','piso'=>11,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>99,'id_proyecto'=>16,'superficie_app'=>53.61,'tipologia'=>'2D/2B 1S','orientacion'=>'O','piso'=>12,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>100,'id_proyecto'=>16,'superficie_app'=>60.57,'tipologia'=>'2.5D/2B 1S KA','orientacion'=>'P','piso'=>13,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>101,'id_proyecto'=>16,'superficie_app'=>32.97,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>14,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>102,'id_proyecto'=>16,'superficie_app'=>44.68,'tipologia'=>'2D/1B KA','orientacion'=>'P','piso'=>15,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>103,'id_proyecto'=>2,'superficie_app'=>34.55,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>1,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>104,'id_proyecto'=>2,'superficie_app'=>63.78,'tipologia'=>'2D/2B KC','orientacion'=>'N','piso'=>2,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>105,'id_proyecto'=>2,'superficie_app'=>36.88,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>3,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>106,'id_proyecto'=>2,'superficie_app'=>47.51,'tipologia'=>'2D/2B 2S','orientacion'=>'S','piso'=>4,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>107,'id_proyecto'=>2,'superficie_app'=>52.65,'tipologia'=>'2D/2B 2S','orientacion'=>'S','piso'=>5,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>108,'id_proyecto'=>2,'superficie_app'=>44.42,'tipologia'=>'2D/2B','orientacion'=>'S','piso'=>6,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>109,'id_proyecto'=>2,'superficie_app'=>35.46,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>7,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>110,'id_proyecto'=>2,'superficie_app'=>53.71,'tipologia'=>'2D/2B 2S','orientacion'=>'P','piso'=>8,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>111,'id_proyecto'=>2,'superficie_app'=>35.18,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>9,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>112,'id_proyecto'=>2,'superficie_app'=>35.18,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>10,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>113,'id_proyecto'=>2,'superficie_app'=>51.70,'tipologia'=>'2D/2B','orientacion'=>'P','piso'=>11,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>114,'id_proyecto'=>2,'superficie_app'=>36.55,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>12,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>115,'id_proyecto'=>2,'superficie_app'=>34.59,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>13,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>116,'id_proyecto'=>13,'superficie_app'=>51.41,'tipologia'=>'2S/2B','orientacion'=>'N','piso'=>1,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>117,'id_proyecto'=>13,'superficie_app'=>64.23,'tipologia'=>'2D/2B KL','orientacion'=>'N','piso'=>2,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>118,'id_proyecto'=>13,'superficie_app'=>50.81,'tipologia'=>'2D/2B KA','orientacion'=>'N','piso'=>3,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>119,'id_proyecto'=>13,'superficie_app'=>45.48,'tipologia'=>'1.5S/2B KA','orientacion'=>'S','piso'=>4,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>120,'id_proyecto'=>13,'superficie_app'=>35.67,'tipologia'=>'1D/1B','orientacion'=>'S','piso'=>5,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>121,'id_proyecto'=>13,'superficie_app'=>27.85,'tipologia'=>' STUDIO','orientacion'=>'S','piso'=>6,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>122,'id_proyecto'=>13,'superficie_app'=>44.90,'tipologia'=>'1.5S/2B','orientacion'=>'O','piso'=>7,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>123,'id_proyecto'=>13,'superficie_app'=>35.45,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>8,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>124,'id_proyecto'=>13,'superficie_app'=>36.61,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>9,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>125,'id_proyecto'=>13,'superficie_app'=>36.61,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>10,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>126,'id_proyecto'=>13,'superficie_app'=>35.64,'tipologia'=>'1D/1B','orientacion'=>'P','piso'=>11,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>127,'id_proyecto'=>13,'superficie_app'=>34.57,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>12,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>128,'id_proyecto'=>13,'superficie_app'=>36.61,'tipologia'=>'1D/1B','orientacion'=>'O','piso'=>13,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>129,'id_proyecto'=>13,'superficie_app'=>53.45,'tipologia'=>'2SD/2B KA','orientacion'=>'P','piso'=>14,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>130,'id_proyecto'=>13,'superficie_app'=>46.97,'tipologia'=>'1,5D/2B KA','orientacion'=>'S','piso'=>15,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>131,'id_proyecto'=>13,'superficie_app'=>46.89,'tipologia'=>'1,5D/2B KA','orientacion'=>'N','piso'=>16,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>132,'id_proyecto'=>13,'superficie_app'=>53.47,'tipologia'=>'2D/2B KA','orientacion'=>'N','piso'=>17,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>133,'id_proyecto'=>13,'superficie_app'=>53.34,'tipologia'=>'2SD/2B KA','orientacion'=>'N','piso'=>18,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>134,'id_proyecto'=>13,'superficie_app'=>35.64,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>19,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>135,'id_proyecto'=>13,'superficie_app'=>36.61,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>20,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>136,'id_proyecto'=>13,'superficie_app'=>36.61,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>21,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>137,'id_proyecto'=>13,'superficie_app'=>35.64,'tipologia'=>'1D/1B','orientacion'=>'N','piso'=>22,'estado' => 1,'fecha_ingreso' => date('Y-m-d H:m:s'));


        foreach($lista_registro as $key => $value)
        {
            DB::table('proyecto_datos')->insert([
                'id' => $value->id,
                'id_proyecto' => $value->id_proyecto,

                'superficie_app' =>$value->superficie_app,
                'tipologia' =>$value->tipologia,
                'orientacion' =>$value->orientacion,
                'piso' =>$value->piso,

                'estado' => $value->estado,
                'fecha_ingreso' => date('Y-m-d H:i:s')
            ]);
        }

    }
}
