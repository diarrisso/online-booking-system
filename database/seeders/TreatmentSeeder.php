<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Treatment;
use DateMalformedStringException;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Random\RandomException;

class TreatmentSeeder extends Seeder
{
    /**
     * @throws DateMalformedStringException
     * @throws RandomException
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');

        if (Patient::count() === 0 || Doctor::count() === 0) {
            $this->command->warn('No Seeder !!!!');
            return;
        }

        $behandlungsarten = [
            'Antibiotikatherapie' => [
                'desc' => 'Systemische Antibiotikagabe nach Antibiogramm',
                'dauer' => $faker->numberBetween(7, 14)
            ],
            'Chemotherapie' => [
                'desc' => 'Zytostatische Therapie nach Protokoll',
                'dauer' => $faker->numberBetween(21, 180)
            ],
            'Strahlentherapie' => [
                'desc' => 'Radiotherapie mit Linearbeschleuniger',
                'dauer' => $faker->numberBetween(14, 42)
            ],
            'Physiotherapie' => [
                'desc' => 'Krankengymnastik nach Heilmittelplan',
                'dauer' => $faker->numberBetween(10, 30)
            ],
            'Psychotherapie' => [
                'desc' => 'Verhaltenstherapie nach ICD-10',
                'dauer' => $faker->numberBetween(30, 365)
            ],
            'Antikoagulation' => [
                'desc' => 'Thromboseprophylaxe mit NOAK',
                'dauer' => $faker->numberBetween(30, 90)
            ],
            'Diabeteseinstellung' => [
                'desc' => 'Blutzuckeroptimierung nach DDG-Leitlinie',
                'dauer' => $faker->numberBetween(14, 60)
            ],
            'Schmerztherapie' => [
                'desc' => 'Multimodales Schmerzmanagement',
                'dauer' => $faker->numberBetween(7, 30)
            ],
            'Wundmanagement' => [
                'desc' => 'Professionelle Wundversorgung nach TIMP',
                'dauer' => $faker->numberBetween(7, 60)
            ],
            'Rehabilitation' => [
                'desc' => 'Anschlussheilbehandlung (AHB)',
                'dauer' => $faker->numberBetween(21, 28)
            ]
        ];

        $status = [
            'geplant' => 0.2,
            'laufend' => 0.5,
            'abgeschlossen' => 0.25,
            'pausiert' => 0.03,
            'abgebrochen' => 0.02
        ];

        $appointments = Appointment::pluck('id')->toArray();

        foreach (range(1, 100) as $i) {
            $behandlungsKey = array_rand($behandlungsarten);
            $behandlung = $behandlungsarten[$behandlungsKey];

            $startDatum = $faker->dateTimeBetween('-1 year', '+1 month');
            $endDatum = (clone $startDatum)->modify('+'.$behandlung['dauer'].' days');

            $statusKey = $this->weightedRandom(array_keys($status), array_values($status));

            Treatment::create([
                'patient_id' => Patient::inRandomOrder()->first()->id,
                'appointment_id' => $faker->optional(0.65)->randomElement($appointments),
                'doctor_id' => Doctor::inRandomOrder()->first()->id,
                'name' => $behandlungsKey,
                'description' => $behandlung['desc'],
                'start_date' => $startDatum,
                'end_date' => $endDatum,
                'status' => $statusKey,
                'notes' => $this->generateNotes($statusKey, $faker),
                'created_at' => $startDatum,
                'updated_at' => $faker->dateTimeBetween($startDatum, $endDatum),
            ]);
        }
    }


    protected function generateNotes($status, $faker)
    {
        $notes = [
            'geplant' => [
                'Termin mit Patient vereinbart',
                'Laborwerte vor Behandlungsbeginn erforderlich',
                'Aufklärung steht noch aus'
            ],
            'laufend' => [
                'Patient zeigt gute Compliance',
                'Nebenwirkungen: '.$faker->randomElement(['Übelkeit', 'Müdigkeit', 'Kopfschmerzen']),
                'Dosis angepasst auf '.$faker->randomElement(['50mg', '75mg', '100mg'])
            ],
            'abgeschlossen' => [
                'Therapie erfolgreich beendet',
                'Patient beschwerdefrei',
                'Abschlussuntersuchung durchgeführt'
            ],
            'pausiert' => [
                'Therapiepause wegen '.$faker->randomElement(['Laborwerten', 'Nebenwirkungen', 'Urlaub']),
                'Wiedervorstellung in '.$faker->numberBetween(1, 4).' Wochen'
            ],
            'abgebrochen' => [
                'Abbruch wegen '.$faker->randomElement(['Nebenwirkungen', 'Non-Compliance', 'fehlender Wirkung']),
                'Alternative Therapie eingeleitet'
            ]
        ];

        return $faker->optional(0.7)->randomElement($notes[$status]);
    }

    /**
     * @throws RandomException
     */
    protected function weightedRandom(array $values, array $weights)
    {
        $totalWeight = array_sum($weights);
        $rand = random_int(1, $totalWeight * 1000) / 1000;
        $current = 0;

        foreach ($values as $i => $value) {
            $current += $weights[$i];
            if ($rand <= $current) {
                return $value;
            }
        }

        return $values[0];
    }
}
