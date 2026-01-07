<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(UsuarioSeeder::class);
        $this->call(TipoUsuarioSeeder::class);
        $this->call(EstadoUnidadSeeder::class);
        $this->call(ProyectoSeeder::class);
        $this->call(UnidadSeeder::class);
        $this->call(ProyectoMetaSeeder::class);
        $this->call(ProyectoDatosSeeder::class);
        $this->call(EmpresaSeeder::class);
        $this->call(ClaveApiSeeder::class);
    }
}
