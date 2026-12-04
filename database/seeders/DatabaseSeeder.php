<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@medline.ru'],
            [
                'name' => 'Администратор МедЛайн',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $patient = User::updateOrCreate(
            ['email' => 'patient@medline.ru'],
            [
                'name' => 'Иванов Алексей Сергеевич',
                'password' => Hash::make('password'),
                'role' => 'patient',
            ]
        );

        $services = [
            Service::create([
                'title' => 'Первичный приём врача-терапевта',
                'category' => 'Терапия',
                'price' => 1800.00,
                'duration_minutes' => 30,
                'description' => 'Комплексный осмотр, сбор анамнеза, измерение давления и составление плана обследования.',
                'is_active' => true,
            ]),
            Service::create([
                'title' => 'Консультация кардиолога + ЭКГ',
                'category' => 'Кардиология',
                'price' => 2900.00,
                'duration_minutes' => 45,
                'description' => 'Приём врача-кардиолога с регистрацией и расшифровкой электрокардиограммы в 12 отведениях.',
                'is_active' => true,
            ]),
            Service::create([
                'title' => 'Приём врача-невролога',
                'category' => 'Неврология',
                'price' => 2200.00,
                'duration_minutes' => 40,
                'description' => 'Диагностика заболеваний центральной и периферической нервной системы, подбор терапии.',
                'is_active' => true,
            ]),
            Service::create([
                'title' => 'УЗИ органов брюшной полости',
                'category' => 'Диагностика',
                'price' => 2500.00,
                'duration_minutes' => 30,
                'description' => 'Ультразвуковое исследование печени, желчного пузыря, поджелудочной железы и селезёнки.',
                'is_active' => true,
            ]),
            Service::create([
                'title' => 'УЗИ сердца (Эхокардиография)',
                'category' => 'Диагностика',
                'price' => 3200.00,
                'duration_minutes' => 40,
                'description' => 'Оценка структуры и сократительной функции миокарда и клапанного аппарата сердца.',
                'is_active' => true,
            ]),
            Service::create([
                'title' => 'Общий клинический анализ крови (ОАК)',
                'category' => 'Лаборатория',
                'price' => 750.00,
                'duration_minutes' => 15,
                'description' => 'Развёрнутый анализ крови с лейкоцитарной формулой и СОЭ. Готовность в течение 1 дня.',
                'is_active' => true,
            ]),
        ];

        $doc1 = Doctor::create([
            'full_name' => 'Смирнова Елена Викторовна',
            'specialty' => 'Врач-терапевт высшей категории',
            'experience_years' => 14,
            'bio' => 'Специализируется на диагностике и лечении заболеваний внутренних органов, профилактике сезонных инфекций и ведении пациентов с хроническими патологиями.',
            'is_active' => true,
        ]);
        $doc1->services()->attach([$services[0]->id, $services[5]->id]);

        $doc2 = Doctor::create([
            'full_name' => 'Ковалёв Андрей Николаевич',
            'specialty' => 'Врач-кардиолог, к.м.н.',
            'experience_years' => 18,
            'bio' => 'Эксперт в области лечения артериальной гипертензии, ишемической болезни сердца и нарушений ритма. Проводит функциональную диагностику.',
            'is_active' => true,
        ]);
        $doc2->services()->attach([$services[1]->id, $services[4]->id]);

        $doc3 = Doctor::create([
            'full_name' => 'Морозова Наталья Олеговна',
            'specialty' => 'Врач-невролог',
            'experience_years' => 9,
            'bio' => 'Занимается лечением головных болей, мигреней, остеохондроза, вегетативных расстройств и нарушений сна.',
            'is_active' => true,
        ]);
        $doc3->services()->attach([$services[2]->id]);

        $doc4 = Doctor::create([
            'full_name' => 'Громов Дмитрий Павлович',
            'specialty' => 'Врач ультразвуковой диагностики',
            'experience_years' => 11,
            'bio' => 'Проводит экспертные УЗИ-исследования взрослым и детям на оборудовании экспертного класса.',
            'is_active' => true,
        ]);
        $doc4->services()->attach([$services[3]->id, $services[4]->id]);

        Appointment::create([
            'user_id' => $patient->id,
            'doctor_id' => $doc2->id,
            'service_id' => $services[1]->id,
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '10:30',
            'status' => 'confirmed',
            'patient_name' => $patient->name,
            'patient_phone' => '+7 (900) 123-45-67',
            'comment' => 'Периодическое повышение давления по вечерам.',
        ]);

        Appointment::create([
            'user_id' => $patient->id,
            'doctor_id' => $doc1->id,
            'service_id' => $services[0]->id,
            'appointment_date' => now()->subDays(5)->toDateString(),
            'appointment_time' => '14:00',
            'status' => 'completed',
            'patient_name' => $patient->name,
            'patient_phone' => '+7 (900) 123-45-67',
            'comment' => 'Плановый осмотр.',
        ]);

        Review::create([
            'user_id' => $patient->id,
            'doctor_id' => $doc1->id,
            'rating' => 5,
            'text' => 'Очень внимательный врач! Елена Викторовна подробно ответила на все вопросы и назначила эффективное лечение без лишних препаратов.',
            'is_published' => true,
        ]);

        Review::create([
            'user_id' => $patient->id,
            'doctor_id' => $doc2->id,
            'rating' => 5,
            'text' => 'Отличная клиника «МедЛайн», никакой очереди, ЭКГ сделали прямо на приёме у Андрея Николаевича. Рекомендую!',
            'is_published' => true,
        ]);
    }
}
