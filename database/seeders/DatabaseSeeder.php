<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Camere
        DB::table('camere')->insert([
            [
                'id' => 1,
                'nome' => 'Camera del Granaio',
                'slug' => 'camera-del-granaio',
                'descrizione' => 'Ampia matrimoniale mansardata con travi a vista originali, bagno privato con doccia walk-in e balcone panoramico affacciato sulla corte interna.',
                'capienza_max' => 2,
                'prezzo_notte' => 95.00,
                'metri_quadri' => 26,
                'caratteristiche' => 'Travi a vista, Bagno privato, Balcone sulla corte, Aria condizionata, Wi-Fi fibra',
                'adatta_famiglie' => false,
                'attiva' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'nome' => 'Stanza del Cortile',
                'slug' => 'stanza-del-cortile',
                'descrizione' => 'Camera intima e silenziosa al piano terra con affaccio diretto sul giardino, letto matrimoniale queen-size e angolo scrivania compatto.',
                'capienza_max' => 2,
                'prezzo_notte' => 85.00,
                'metri_quadri' => 22,
                'caratteristiche' => 'Affaccio giardino, Scrivania compatta, Bagno privato, Ingresso indipendente, Wi-Fi fibra',
                'adatta_famiglie' => false,
                'attiva' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'nome' => 'Camera della Vite',
                'slug' => 'camera-della-vite',
                'descrizione' => 'La nostra stanza più spaziosa, pensata per coppie con bambini o piccoli gruppi di amici. Dotata di letto matrimoniale e comodo divano letto.',
                'capienza_max' => 4,
                'prezzo_notte' => 120.00,
                'metri_quadri' => 34,
                'caratteristiche' => 'Letto matrimoniale + divano letto, Bagno privato, Vista vigneto, Bollitore tisane, Wi-Fi fibra',
                'adatta_famiglie' => true,
                'attiva' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 2. Servizi del B&B
        DB::table('servizi')->insert([
            [
                'nome' => 'Colazione fatta in casa',
                'descrizione' => 'Torte appena sfornate, pane croccante, confetture locali, frutta di stagione e caffetteria servita dalle 07:30 alle 10:00.',
                'incluso' => true,
                'costo_extra' => 0.00,
                'icona' => 'fa-mug-hot',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Parcheggio privato gratuito',
                'descrizione' => 'Posto auto riservato all interno della proprietà video-sorvegliata, senza bisogno di prenotazione.',
                'incluso' => true,
                'costo_extra' => 0.00,
                'icona' => 'fa-square-parking',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Wi-Fi fibra veloce',
                'descrizione' => 'Copertura stabile in tutte le camere e negli spazi comuni, adatta anche per lavorare un ora al pc.',
                'incluso' => true,
                'costo_extra' => 0.00,
                'icona' => 'fa-wifi',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Deposito bici coperto',
                'descrizione' => 'Spazio chiuso e sicuro per biciclette con presa per ricarica e-bike e kit base manutenzione.',
                'incluso' => true,
                'costo_extra' => 0.00,
                'icona' => 'fa-bicycle',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Ospitalità piccoli animali',
                'descrizione' => 'Accogliamo volentieri cani di piccola taglia previa segnalazione al momento della richiesta.',
                'incluso' => false,
                'costo_extra' => 10.00,
                'icona' => 'fa-paw',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Check-in flessibile',
                'descrizione' => 'Arrivo standard dalle 14:30 alle 19:30; possibilità di self check-in su accordo anticipato.',
                'incluso' => true,
                'costo_extra' => 0.00,
                'icona' => 'fa-clock',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 3. Prenotazioni di esempio (per testare il filtro disponibilità di Franco)
        DB::table('prenotazioni')->insert([
            [
                'camera_id' => 1,
                'nome_ospite' => 'Marco Rossi',
                'email_ospite' => 'marco.rossi@example.com',
                'numero_ospiti' => 2,
                'check_in' => Carbon::today()->addDays(3)->toDateString(),
                'check_out' => Carbon::today()->addDays(6)->toDateString(),
                'stato' => 'confermata',
                'note' => 'Arrivo previsto verso le 16:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'camera_id' => 3,
                'nome_ospite' => 'Elena Bianchi',
                'email_ospite' => 'elena.bianchi@example.com',
                'numero_ospiti' => 3,
                'check_in' => Carbon::today()->addDays(5)->toDateString(),
                'check_out' => Carbon::today()->addDays(8)->toDateString(),
                'stato' => 'confermata',
                'note' => 'Richiesta culla aggiuntiva',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
