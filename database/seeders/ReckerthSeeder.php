<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReckerthSeeder extends Seeder
{
    public function run()
    {
        // 1. ANRECHNUNG
        DB::table('ANRECHNUNG')->upsert([
            ['A_ID'=>10,'BESCHREIBUNG'=>'Projektbetreuung','STUNDEN'=>2],
            ['A_ID'=>11,'BESCHREIBUNG'=>'AG Leitung','STUNDEN'=>1],
            ['A_ID'=>12,'BESCHREIBUNG'=>'Schulhomepage','STUNDEN'=>3],
            ['A_ID'=>13,'BESCHREIBUNG'=>'Koordination Berufsschule','STUNDEN'=>4],
            ['A_ID'=>14,'BESCHREIBUNG'=>'Praktikumsbetreuung','STUNDEN'=>2],
            ['A_ID'=>15,'BESCHREIBUNG'=>'Mentorenprogramm','STUNDEN'=>1],
            ['A_ID'=>16,'BESCHREIBUNG'=>'Bibliotheksaufsicht','STUNDEN'=>1],
            ['A_ID'=>17,'BESCHREIBUNG'=>'Schülervertretung','STUNDEN'=>2],
            ['A_ID'=>18,'BESCHREIBUNG'=>'Fachschaftsleitung','STUNDEN'=>3],
            ['A_ID'=>19,'BESCHREIBUNG'=>'Sportorganisation','STUNDEN'=>2],
        ], ['A_ID']);

        // 2. LEHRER
        DB::table('LEHRER')->upsert([
            ['L_ID'=>1,'NAME'=>'Kraus','KÜRZEL'=>'KRS','ARBEITSSTUNDEN'=>27,'UEBRIGE_STUNDEN'=>27],
            ['L_ID'=>2,'NAME'=>'Nöh','KÜRZEL'=>'NOE','ARBEITSSTUNDEN'=>25,'UEBRIGE_STUNDEN'=>25],
            ['L_ID'=>3,'NAME'=>'Golke','KÜRZEL'=>'GLK','ARBEITSSTUNDEN'=>28,'UEBRIGE_STUNDEN'=>28],
            ['L_ID'=>4,'NAME'=>'Seebaum','KÜRZEL'=>'SBM','ARBEITSSTUNDEN'=>26,'UEBRIGE_STUNDEN'=>26],
            ['L_ID'=>5,'NAME'=>'Voss','KÜRZEL'=>'VSS','ARBEITSSTUNDEN'=>29,'UEBRIGE_STUNDEN'=>29],
            ['L_ID'=>6,'NAME'=>'Eschbach','KÜRZEL'=>'ESB','ARBEITSSTUNDEN'=>27,'UEBRIGE_STUNDEN'=>27],
            ['L_ID'=>7,'NAME'=>'Jalsai','KÜRZEL'=>'JLS','ARBEITSSTUNDEN'=>30,'UEBRIGE_STUNDEN'=>30],
            ['L_ID'=>8,'NAME'=>'Franke','KÜRZEL'=>'FRK','ARBEITSSTUNDEN'=>28,'UEBRIGE_STUNDEN'=>28],
            ['L_ID'=>9,'NAME'=>'Bleiweß','KÜRZEL'=>'BLW','ARBEITSSTUNDEN'=>25,'UEBRIGE_STUNDEN'=>25],
            ['L_ID'=>10,'NAME'=>'Müller','KÜRZEL'=>'MUE','ARBEITSSTUNDEN'=>26,'UEBRIGE_STUNDEN'=>26],
        ], ['L_ID']);

        // 3. ANR_LEHRER
        DB::table('ANR_LEHRER')->upsert([
            ['ID'=>100,'L_ID'=>1,'A_ID'=>10],
            ['ID'=>101,'L_ID'=>2,'A_ID'=>11],
            ['ID'=>102,'L_ID'=>3,'A_ID'=>12],
            ['ID'=>103,'L_ID'=>4,'A_ID'=>13],
            ['ID'=>104,'L_ID'=>5,'A_ID'=>14],
            ['ID'=>105,'L_ID'=>6,'A_ID'=>15],
            ['ID'=>106,'L_ID'=>7,'A_ID'=>16],
            ['ID'=>107,'L_ID'=>8,'A_ID'=>17],
            ['ID'=>108,'L_ID'=>9,'A_ID'=>18],
            ['ID'=>109,'L_ID'=>10,'A_ID'=>19],
        ], ['ID']);

        // 4. MEHRARBEIT
        DB::table('MEHRARBEIT')->upsert([
            ['M_ID'=>20,'BESCHREIBUNG'=>'Vertretung','STUNDEN'=>4],
            ['M_ID'=>21,'BESCHREIBUNG'=>'Elternabend','STUNDEN'=>2],
            ['M_ID'=>22,'BESCHREIBUNG'=>'Klausuraufsicht','STUNDEN'=>3],
            ['M_ID'=>23,'BESCHREIBUNG'=>'Exkursion','STUNDEN'=>5],
            ['M_ID'=>24,'BESCHREIBUNG'=>'Projekttag','STUNDEN'=>2],
            ['M_ID'=>25,'BESCHREIBUNG'=>'Nachhilfe Betreuung','STUNDEN'=>1],
            ['M_ID'=>26,'BESCHREIBUNG'=>'Krankheitsvertretung','STUNDEN'=>4],
            ['M_ID'=>27,'BESCHREIBUNG'=>'Fachkonferenz','STUNDEN'=>2],
            ['M_ID'=>28,'BESCHREIBUNG'=>'Abiturkorrektur','STUNDEN'=>6],
            ['M_ID'=>29,'BESCHREIBUNG'=>'Fortbildung','STUNDEN'=>3],
        ], ['M_ID']);

        // 5. MEHR_LEHRER
        DB::table('MEHR_LEHRER')->upsert([
            ['ID'=>200,'M_ID'=>20,'L_ID'=>1],
            ['ID'=>201,'M_ID'=>21,'L_ID'=>2],
            ['ID'=>202,'M_ID'=>22,'L_ID'=>3],
            ['ID'=>203,'M_ID'=>23,'L_ID'=>4],
            ['ID'=>204,'M_ID'=>24,'L_ID'=>5],
            ['ID'=>205,'M_ID'=>25,'L_ID'=>6],
            ['ID'=>206,'M_ID'=>26,'L_ID'=>7],
            ['ID'=>207,'M_ID'=>27,'L_ID'=>8],
            ['ID'=>208,'M_ID'=>28,'L_ID'=>9],
            ['ID'=>209,'M_ID'=>29,'L_ID'=>10],
        ], ['ID']);

        // 6. EMPLOYEES
        DB::table('EMPLOYEES')->upsert([
            ['EMPLOYEE_ID'=>100,'FIRST_NAME'=>'Steven','LAST_NAME'=>'King','SALARY'=>24000,'COMMISSION_PCT'=>0.10],
            ['EMPLOYEE_ID'=>101,'FIRST_NAME'=>'Neena','LAST_NAME'=>'Kochhar','SALARY'=>17000,'COMMISSION_PCT'=>0.05],
            ['EMPLOYEE_ID'=>102,'FIRST_NAME'=>'Lex','LAST_NAME'=>'De Haan','SALARY'=>17000,'COMMISSION_PCT'=>null],
        ], ['EMPLOYEE_ID']);

        // 7. SUPERHELDEN
        DB::table('SUPERHELDEN')->upsert([
            ['SH_NAME'=>'Dark Knight'],
        ], ['SH_NAME']);
    }
}
