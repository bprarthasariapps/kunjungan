<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // ===== Data hasil import dari Excel =====
            ['name' => 'Erni Indrayani', 'username' => 'erni_indrayani', 'email' => 'dirut@gmail.com', 'password' => '4567', 'role' => 'admin', 'cabang' => 'none'],
            // ['name' => 'Dimas', 'username' => 'dimas', 'email' => 'direktur@gmail.com', 'password' => '4567', 'role' => 'admin', 'cabang' => 'none'],
            // ['name' => 'DEWI_pusat', 'username' => 'dewi_pusat', 'email' => 'dewi@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'DWI_pusat', 'username' => 'dwi_pusat', 'email' => 'dwi@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ISMAIL_pusat', 'username' => 'ismail_pusat', 'email' => 'ismail@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ANIS_pusat', 'username' => 'anis_pusat', 'email' => 'anis@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SUSILO_pusat', 'username' => 'susilo_pusat', 'email' => 'susilo@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'MARIANA_pusat', 'username' => 'mariana_pusat', 'email' => 'mariana@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'WAHYU_pusat', 'username' => 'wahyu_pusat', 'email' => 'wahyu@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'MUS_pusat', 'username' => 'mus_pusat', 'email' => 'mus@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'EGRI_pusat', 'username' => 'egri_pusat', 'email' => 'egri@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'AJI_pusat', 'username' => 'aji_pusat', 'email' => 'aji@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SARI_pusat', 'username' => 'sari_pusat', 'email' => 'sari@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SUYANTI_pusat', 'username' => 'suyanti_pusat', 'email' => 'suyanti@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'DORO_pusat', 'username' => 'doro_pusat', 'email' => 'doro@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'AKNAN_analis', 'username' => 'aknan_pusat', 'email' => 'aknan@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'BAYU_wng', 'username' => 'bayu_wng', 'email' => 'bayuwng@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'HOUSELN_pusat', 'username' => 'houseln_pusat', 'email' => 'houseln@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'EDO_pusat', 'username' => 'edo_pusat', 'email' => 'edo@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'NELA_skh', 'username' => 'nela_skh', 'email' => 'nela@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'NELA_slik', 'username' => 'nela_slik', 'email' => 'nelaslik@gmail.com', 'password' => '2211', 'role' => 'analis', 'cabang' => 'sukoharjo'],
            // ['name' => 'ELISA_pusat', 'username' => 'elisa_pusat', 'email' => 'elisa@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'RYANDIKA_pusat', 'username' => 'ryandika_pusat', 'email' => 'ryandika@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'PUSPASARI_pusat', 'username' => 'puspa_pusat', 'email' => 'puspasari@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'INTAN_pusat', 'username' => 'intan_pusat', 'email' => 'intan@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'BELLA_skh', 'username' => 'bella_skh', 'email' => 'bella@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'DHANTY_wng', 'username' => 'dhanty_wng', 'email' => 'dhanty@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'YUSUF_pusat', 'username' => 'yusuf_pusat', 'email' => 'yusuf@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'NOVITA_pusat', 'username' => 'novita_pusat', 'email' => 'novita@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ANITA_skh', 'username' => 'anita_skh', 'email' => 'anita@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'DELLA_pusat', 'username' => 'della_pusat', 'email' => 'della@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'RUSDIANA_pusat', 'username' => 'rusdiana_pusat', 'email' => 'rusdiana@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ARI_pusat', 'username' => 'ari_pusat', 'email' => 'ari@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ENDANG_pusat', 'username' => 'endang_pusat', 'email' => 'endang@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ERNAWATI_pusat', 'username' => 'ernawati_pusat', 'email' => 'ernawati@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'NURHASIM_skh', 'username' => 'nurhasim_pusat', 'email' => 'nurhasim@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'ARVIAN_pusat', 'username' => 'arvian_pusat', 'email' => 'arvian@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'RESA_pusat', 'username' => 'resa_pusat', 'email' => 'resa@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'IVA_pusat', 'username' => 'iva_pusat', 'email' => 'iva@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'EKO_wng', 'username' => 'eko_wng', 'email' => 'ekokris@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'RIZKY_pusat', 'username' => 'rizky_pusat', 'email' => 'rizky@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SUWARDI_pusat', 'username' => 'suwardi_pusat', 'email' => 'suwardi@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'BAYU_pusat', 'username' => 'bayu_pusat', 'email' => 'bayupusat@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SIGIT_pusat', 'username' => 'sigit_pusat', 'email' => 'sigit@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'RONANG_pusat', 'username' => 'ronang_pusat', 'email' => 'ronang@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'HARI_pusat', 'username' => 'hari_pusat', 'email' => 'hari@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SUYANTO_pusat', 'username' => 'suyanto_pusat', 'email' => 'suyanto@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ERIK_pusat', 'username' => 'erik_pusat', 'email' => 'erik@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SLAMET_pusat', 'username' => 'slamet_pusat', 'email' => 'slamet@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ASEP_skh', 'username' => 'asep_skh', 'email' => 'asep@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'TYO_skh', 'username' => 'tyo_skh', 'email' => 'tyo@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'ROSITA_pusat', 'username' => 'rosita_pusat', 'email' => 'rosita@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'niken_skh', 'username' => 'niken_skh', 'email' => 'niken@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'AHMAD_pusat', 'username' => 'ahmad_pusat', 'email' => 'ahmad@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SRI_skh', 'username' => 'sri_skh', 'email' => 'sri@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'RATIH_skh', 'username' => 'ratih_skh', 'email' => 'ratih@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'DINDA_skh', 'username' => 'dinda_skh', 'email' => 'dinda@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'FREDI_skh', 'username' => 'fredi_skh', 'email' => 'fredi@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'HANDOKO_skh', 'username' => 'handoko_skh', 'email' => 'handoko@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'EKO_skh', 'username' => 'eko_skh', 'email' => 'ekosuluh@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'FIDHA_pusat', 'username' => 'fidha_pusat', 'email' => 'fidha@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'PUTRI_wng', 'username' => 'putri_wng', 'email' => 'putri@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'PUTRI_slik', 'username' => 'putri_slik', 'email' => 'putrislik@gmail.com', 'password' => '1234', 'role' => 'analis', 'cabang' => 'wonogiri'],
            // ['name' => 'NATHANIA_wng', 'username' => 'nathania_wng', 'email' => 'nathania@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'MURNINUR_wng', 'username' => 'murninur_wng', 'email' => 'murninur@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'DRAJAD_wng', 'username' => 'drajad_wng', 'email' => 'drajad@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'ANTON_wng', 'username' => 'anton_wng', 'email' => 'anton@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'MULYADI_wng', 'username' => 'mulyadi_wng', 'email' => 'mulyadi@gmail.com', 'password' => '1122', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'SINDI_skh', 'username' => 'sindi_skh', 'email' => 'sindi@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'sukoharjo'],
            // ['name' => 'MUHAMMAD_wng', 'username' => 'muhammad_wng', 'email' => 'muhammad@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'DWI_wng', 'username' => 'dwi_wng', 'email' => 'dwiwng@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'wonogiri'],
            // ['name' => 'BIMA_pusat', 'username' => 'bima_pusat', 'email' => 'bima@gmail.com', 'password' => 'password', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'SALESTINUS_pusat', 'username' => 'salestinus_pusat', 'email' => 'salestinus@gmail.com', 'password' => '2211', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'REZHA_pusat', 'username' => 'rezha_pusat', 'email' => 'rezha@gmail.com', 'password' => '4321', 'role' => 'user', 'cabang' => 'pusat'],
            // ['name' => 'DAVID_wng', 'username' => 'david_pusat', 'email' => 'david@gmail.com', 'password' => '1234', 'role' => 'user', 'cabang' => 'wonogiri'],        
        ];

        foreach ($users as $data) {
            User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => strtolower($data['role']),
                'cabang' => $data['cabang'] === 'Tidak Ada (admin)' ? 'none' : strtolower($data['cabang']),
            ]);
        }
    }
}
