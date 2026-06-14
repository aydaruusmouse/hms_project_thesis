<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\LaboratoryOrder;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class HmsSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            Patient::updateOrCreate(
                ['patient_code' => 'PAT-20260101-0001'],
                [
                    'full_name' => 'Sarah Johnson',
                    'date_of_birth' => '1985-03-12',
                    'gender' => 'Female',
                    'phone' => '555-0101',
                    'email' => 'sarah.j@email.com',
                    'address' => '12 Oak St',
                    'blood_group' => 'O+',
                    'emergency_contact' => '555-0102',
                ]
            ),
            Patient::updateOrCreate(
                ['patient_code' => 'PAT-20260101-0002'],
                [
                    'full_name' => 'Michael Chen',
                    'date_of_birth' => '1992-07-22',
                    'gender' => 'Male',
                    'phone' => '555-0201',
                    'email' => 'm.chen@email.com',
                    'address' => '45 Pine Ave',
                    'blood_group' => 'A+',
                    'emergency_contact' => '555-0202',
                ]
            ),
            Patient::updateOrCreate(
                ['patient_code' => 'PAT-20260101-0003'],
                [
                    'full_name' => 'Emily Davis',
                    'date_of_birth' => '1978-11-05',
                    'gender' => 'Female',
                    'phone' => '555-0301',
                    'email' => 'emily.d@email.com',
                    'address' => '8 Maple Rd',
                    'blood_group' => 'B-',
                    'emergency_contact' => '555-0302',
                ]
            ),
        ];

        $doctors = [
            Doctor::updateOrCreate(
                ['doctor_code' => 'DOC-20260101-0001'],
                [
                    'full_name' => 'Dr. James Wilson',
                    'specialty' => 'Cardiology',
                    'department' => 'Internal Medicine',
                    'phone' => '555-1001',
                    'email' => 'j.wilson@hospital.com',
                    'license_number' => 'MD-45201',
                ]
            ),
            Doctor::updateOrCreate(
                ['doctor_code' => 'DOC-20260101-0002'],
                [
                    'full_name' => 'Dr. Lisa Park',
                    'specialty' => 'Hematology',
                    'department' => 'Laboratory Medicine',
                    'phone' => '555-1002',
                    'email' => 'l.park@hospital.com',
                    'license_number' => 'MD-45202',
                ]
            ),
            Doctor::updateOrCreate(
                ['doctor_code' => 'DOC-20260101-0003'],
                [
                    'full_name' => 'Dr. Robert Kim',
                    'specialty' => 'General Practice',
                    'department' => 'Outpatient',
                    'phone' => '555-1003',
                    'email' => 'r.kim@hospital.com',
                    'license_number' => 'MD-45203',
                ]
            ),
        ];

        $appointments = [
            Appointment::updateOrCreate(
                ['appointment_code' => 'APT-20260101-0001'],
                [
                    'patient_id' => $patients[0]->id,
                    'doctor_id' => $doctors[0]->id,
                    'appointment_date' => '2026-06-10',
                    'appointment_time' => '09:00',
                    'status' => 'scheduled',
                    'reason' => 'Chest pain follow-up',
                ]
            ),
            Appointment::updateOrCreate(
                ['appointment_code' => 'APT-20260101-0002'],
                [
                    'patient_id' => $patients[1]->id,
                    'doctor_id' => $doctors[2]->id,
                    'appointment_date' => '2026-06-10',
                    'appointment_time' => '10:30',
                    'status' => 'completed',
                    'reason' => 'Annual checkup',
                    'notes' => 'Patient stable',
                ]
            ),
            Appointment::updateOrCreate(
                ['appointment_code' => 'APT-20260101-0003'],
                [
                    'patient_id' => $patients[2]->id,
                    'doctor_id' => $doctors[1]->id,
                    'appointment_date' => '2026-06-11',
                    'appointment_time' => '14:00',
                    'status' => 'scheduled',
                    'reason' => 'Blood work review',
                ]
            ),
        ];

        LaboratoryOrder::updateOrCreate(
            ['order_code' => 'LAB-20260101-0001'],
            [
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[0]->id,
                'appointment_id' => $appointments[0]->id,
                'test_name' => 'Complete Blood Count',
                'test_category' => 'Hematology',
                'status' => 'pending',
                'notes' => 'Ordered during cardiology visit',
            ]
        );

        LaboratoryOrder::updateOrCreate(
            ['order_code' => 'LAB-20260101-0002'],
            [
                'patient_id' => $patients[1]->id,
                'doctor_id' => $doctors[2]->id,
                'appointment_id' => $appointments[1]->id,
                'test_name' => 'Lipid Panel',
                'test_category' => 'Biochemistry',
                'status' => 'completed',
                'result' => 'Total Cholesterol: 185 mg/dL',
                'notes' => 'Routine screening',
                'completed_at' => now(),
            ]
        );

        LaboratoryOrder::updateOrCreate(
            ['order_code' => 'LAB-20260101-0003'],
            [
                'patient_id' => $patients[2]->id,
                'doctor_id' => $doctors[1]->id,
                'appointment_id' => $appointments[2]->id,
                'test_name' => 'HbA1c',
                'test_category' => 'Diabetes',
                'status' => 'pending',
                'notes' => 'Pre-appointment labs',
            ]
        );
    }
}
