<?php

namespace Database\Seeders;

use App\Models\AccidentReport;
use App\Models\ClinicalReview;
use App\Models\EmergencyDispatch;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create Healthcare Professionals
        $healthcare1 = User::create([
            'name' => 'Dr. Sarah Johnson',
            'email' => 'sarah.johnson@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $healthcare1->assignRole('healthcare_professional');

        $healthcare2 = User::create([
            'name' => 'Dr. Michael Chen',
            'email' => 'michael.chen@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $healthcare2->assignRole('healthcare_professional');

        // Create Emergency Team Members
        $emergency1 = User::create([
            'name' => 'Emergency Team Lead',
            'email' => 'emergency.team@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $emergency1->assignRole('emergency_team');

        $emergency2 = User::create([
            'name' => 'Paramedic John Doe',
            'email' => 'john.doe@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $emergency2->assignRole('emergency_team');

        // Create Reporters (Regular Users)
        $reporter1 = User::create([
            'name' => 'John Reporter',
            'email' => 'john.reporter@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $reporter1->assignRole('reporter');

        $reporter2 = User::create([
            'name' => 'Jane Citizen',
            'email' => 'jane.citizen@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $reporter2->assignRole('reporter');

        $reporter3 = User::create([
            'name' => 'Bob Smith',
            'email' => 'bob.smith@firstaid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $reporter3->assignRole('reporter');

        // // Create Accident Reports with different types and severities
        // $accidentTypes = ['road_accident', 'burns', 'bleeding', 'electric_shock', 'fracture', 'drowning'];
        // $severityLevels = ['low', 'medium', 'high', 'critical'];
        // $statuses = ['pending', 'under_review', 'dispatched', 'resolved'];

        // // Critical Road Accident - Will be dispatched and resolved
        // $criticalAccident = AccidentReport::create([
        //     'reporter_id' => $reporter1->id,
        //     'accident_type' => 'road_accident',
        //     'description' => 'Major car accident on Highway 1. Multiple vehicles involved. Several people injured with visible bleeding and possible fractures. Immediate medical attention required.',
        //     'severity_level' => 'critical',
        //     'accident_date_time' => now()->subHours(2),
        //     'latitude' => 7.6667,
        //     'longitude' => 36.8333,
        //     'location_text' => 'Highway 1, near Jimma City Center',
        //     'photo_path' => null,
        //     'video_path' => null,
        //     'status' => 'resolved',
        // ]);

        // // High Severity Burns - Under review
        // $burnsAccident = AccidentReport::create([
        //     'reporter_id' => $reporter2->id,
        //     'accident_type' => 'burns',
        //     'description' => 'Kitchen fire accident. Person sustained second-degree burns on hands and arms. Pain is severe. Applied cold water but needs professional medical care.',
        //     'severity_level' => 'high',
        //     'accident_date_time' => now()->subHours(5),
        //     'latitude' => 7.6800,
        //     'longitude' => 36.8400,
        //     'location_text' => 'Residential area, Block 5, Jimma',
        //     'photo_path' => null,
        //     'video_path' => null,
        //     'status' => 'under_review',
        // ]);

        // // Medium Severity Bleeding
        // $bleedingAccident = AccidentReport::create([
        //     'reporter_id' => $reporter1->id,
        //     'accident_type' => 'bleeding',
        //     'description' => 'Deep cut on leg from broken glass. Bleeding is moderate but continuous. Applied pressure but wound needs proper cleaning and stitches.',
        //     'severity_level' => 'medium',
        //     'accident_date_time' => now()->subDays(1),
        //     'latitude' => 7.6500,
        //     'longitude' => 36.8200,
        //     'location_text' => 'Downtown Jimma, near Market Square',
        //     'photo_path' => null,
        //     'video_path' => null,
        //     'status' => 'pending',
        // ]);

        // // Electric Shock - Dispatched
        // $electricAccident = AccidentReport::create([
        //     'reporter_id' => $reporter3->id,
        //     'accident_type' => 'electric_shock',
        //     'description' => 'Worker received electric shock from exposed wire. Unconscious for a few seconds, now conscious but disoriented. No visible burns but complaining of chest pain.',
        //     'severity_level' => 'high',
        //     'accident_date_time' => now()->subHours(8),
        //     'latitude' => 7.7000,
        //     'longitude' => 36.8500,
        //     'location_text' => 'Construction site, Industrial Zone, Jimma',
        //     'photo_path' => null,
        //     'video_path' => null,
        //     'status' => 'dispatched',
        // ]);

        // // Fracture - Resolved
        // $fractureAccident = AccidentReport::create([
        //     'reporter_id' => $reporter2->id,
        //     'accident_type' => 'fracture',
        //     'description' => 'Fall from ladder. Suspected broken arm. Visible deformity, swelling, and severe pain. Person cannot move the arm.',
        //     'severity_level' => 'high',
        //     'accident_date_time' => now()->subDays(2),
        //     'latitude' => 7.6400,
        //     'longitude' => 36.8100,
        //     'location_text' => 'Residential building, Block 3, Jimma',
        //     'photo_path' => null,
        //     'video_path' => null,
        //     'status' => 'resolved',
        // ]);

        // // Drowning - Pending
        // $drowningAccident = AccidentReport::create([
        //     'reporter_id' => $reporter3->id,
        //     'accident_type' => 'drowning',
        //     'description' => 'Near-drowning incident at public pool. Person was pulled out and CPR was performed. Currently breathing but weak. Needs immediate medical evaluation.',
        //     'severity_level' => 'critical',
        //     'accident_date_time' => now()->subMinutes(30),
        //     'latitude' => 7.6700,
        //     'longitude' => 36.8300,
        //     'location_text' => 'Public Swimming Pool, Jimma Sports Complex',
        //     'photo_path' => null,
        //     'video_path' => null,
        //     'status' => 'pending',
        // ]);

        // // Low severity road accident
        // $lowAccident = AccidentReport::create([
        //     'reporter_id' => $reporter1->id,
        //     'accident_type' => 'road_accident',
        //     'description' => 'Minor fender bender. No injuries reported, just vehicle damage. Both parties are fine.',
        //     'severity_level' => 'low',
        //     'accident_date_time' => now()->subDays(3),
        //     'latitude' => 7.6600,
        //     'longitude' => 36.8250,
        //     'location_text' => 'Main Street, Jimma',
        //     'photo_path' => null,
        //     'video_path' => null,
        //     'status' => 'resolved',
        // ]);

        // // Create Clinical Reviews
        // // Review for burns accident
        // $clinicalReview1 = ClinicalReview::create([
        //     'accident_report_id' => $burnsAccident->id,
        //     'healthcare_professional_id' => $healthcare1->id,
        //     'clinical_statement' => 'Patient presents with second-degree burns covering approximately 15% of upper extremities. Burns appear to be partial thickness with some areas showing blisters. No signs of infection at this time. Pain management and proper wound care essential.',
        //     'medical_guidance' => '1. Continue cooling with clean water for 10-15 minutes. 2. Cover with sterile non-adhesive dressing. 3. Administer pain relief (ibuprofen or acetaminophen). 4. Monitor for signs of infection (increased redness, pus, fever). 5. Seek immediate medical attention if burns cover more than 10% of body or if patient shows signs of shock. 6. Avoid breaking blisters. 7. Keep affected area elevated to reduce swelling.',
        // ]);

        // // Review for critical road accident
        // $clinicalReview2 = ClinicalReview::create([
        //     'accident_report_id' => $criticalAccident->id,
        //     'healthcare_professional_id' => $healthcare2->id,
        //     'clinical_statement' => 'Multi-vehicle collision with multiple casualties. Immediate emergency response required. Patients may have internal injuries, fractures, and potential spinal injuries. Do not move patients unless in immediate danger.',
        //     'medical_guidance' => '1. Ensure scene safety before approaching. 2. Call emergency services immediately. 3. Do not move injured persons unless absolutely necessary. 4. Control bleeding with direct pressure. 5. Maintain airway and breathing. 6. Keep patients warm and calm. 7. Monitor vital signs continuously. 8. Wait for professional medical assistance.',
        // ]);

        // // Create Emergency Dispatches
        // // Dispatch for critical road accident
        // $dispatch1 = EmergencyDispatch::create([
        //     'accident_report_id' => $criticalAccident->id,
        //     'dispatched_by' => $emergency1->id,
        //     'assigned_team_member_id' => $emergency2->id,
        //     'status' => 'resolved',
        //     'dispatched_at' => $criticalAccident->created_at->addMinutes(5),
        //     'arrived_at' => $criticalAccident->created_at->addMinutes(25),
        //     'resolved_at' => $criticalAccident->created_at->addMinutes(90),
        //     'notes' => 'Emergency team arrived on scene within 25 minutes. Multiple patients transported to hospital. All critical patients stabilized. Scene cleared after 90 minutes.',
        // ]);

        // // Dispatch for electric shock
        // $dispatch2 = EmergencyDispatch::create([
        //     'accident_report_id' => $electricAccident->id,
        //     'dispatched_by' => $emergency1->id,
        //     'assigned_team_member_id' => $emergency2->id,
        //     'status' => 'on_the_way',
        //     'dispatched_at' => $electricAccident->created_at->addMinutes(10),
        //     'arrived_at' => null,
        //     'resolved_at' => null,
        //     'notes' => 'Emergency team dispatched. En route to construction site. Estimated arrival: 15 minutes.',
        // ]);

        // // Dispatch for fracture (resolved)
        // $dispatch3 = EmergencyDispatch::create([
        //     'accident_report_id' => $fractureAccident->id,
        //     'dispatched_by' => $emergency1->id,
        //     'assigned_team_member_id' => $emergency2->id,
        //     'status' => 'resolved',
        //     'dispatched_at' => $fractureAccident->created_at->addMinutes(8),
        //     'arrived_at' => $fractureAccident->created_at->addMinutes(20),
        //     'resolved_at' => $fractureAccident->created_at->addMinutes(45),
        //     'notes' => 'Patient stabilized with splint. Transported to hospital for X-ray and proper treatment. Fracture confirmed, patient receiving appropriate care.',
        // ]);

        // // Create Notifications
        // // Notifications for critical accident report
        // Notification::create([
        //     'user_id' => $healthcare1->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'New Accident Report',
        //     'message' => 'A new road_accident accident report has been submitted.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $criticalAccident->id,
        //     'read' => true,
        //     'read_at' => now()->subHours(1),
        // ]);

        // Notification::create([
        //     'user_id' => $emergency1->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'Urgent: New Accident Report',
        //     'message' => 'A critical severity road_accident accident has been reported.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $criticalAccident->id,
        //     'read' => true,
        //     'read_at' => now()->subHours(1),
        // ]);

        // Notification::create([
        //     'user_id' => $reporter1->id,
        //     'type' => 'dispatch_started',
        //     'title' => 'Emergency Team Dispatched',
        //     'message' => 'An emergency team has been dispatched to respond to your accident report.',
        //     'notifiable_type' => EmergencyDispatch::class,
        //     'notifiable_id' => $dispatch1->id,
        //     'read' => true,
        //     'read_at' => now()->subHours(1),
        // ]);

        // Notification::create([
        //     'user_id' => $reporter1->id,
        //     'type' => 'emergency_resolved',
        //     'title' => 'Emergency Resolved',
        //     'message' => 'Emergency response status has been updated to: resolved.',
        //     'notifiable_type' => EmergencyDispatch::class,
        //     'notifiable_id' => $dispatch1->id,
        //     'read' => false,
        // ]);

        // // Notifications for burns accident
        // Notification::create([
        //     'user_id' => $healthcare1->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'New Accident Report',
        //     'message' => 'A new burns accident report has been submitted.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $burnsAccident->id,
        //     'read' => true,
        //     'read_at' => now()->subHours(4),
        // ]);

        // Notification::create([
        //     'user_id' => $reporter2->id,
        //     'type' => 'clinical_review_added',
        //     'title' => 'Clinical Review Added',
        //     'message' => 'A healthcare professional has reviewed your accident report and added clinical guidance.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $burnsAccident->id,
        //     'read' => false,
        // ]);

        // // Notifications for electric shock
        // Notification::create([
        //     'user_id' => $emergency1->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'Urgent: New Accident Report',
        //     'message' => 'A high severity electric_shock accident has been reported.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $electricAccident->id,
        //     'read' => true,
        //     'read_at' => now()->subHours(7),
        // ]);

        // Notification::create([
        //     'user_id' => $emergency2->id,
        //     'type' => 'dispatch_assigned',
        //     'title' => 'Emergency Assignment',
        //     'message' => 'You have been assigned to respond to an emergency.',
        //     'notifiable_type' => EmergencyDispatch::class,
        //     'notifiable_id' => $dispatch2->id,
        //     'read' => false,
        // ]);

        // Notification::create([
        //     'user_id' => $reporter3->id,
        //     'type' => 'dispatch_started',
        //     'title' => 'Emergency Team Dispatched',
        //     'message' => 'An emergency team has been dispatched to respond to your accident report.',
        //     'notifiable_type' => EmergencyDispatch::class,
        //     'notifiable_id' => $dispatch2->id,
        //     'read' => false,
        // ]);

        // // Notifications for drowning (pending)
        // Notification::create([
        //     'user_id' => $healthcare1->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'New Accident Report',
        //     'message' => 'A new drowning accident report has been submitted.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $drowningAccident->id,
        //     'read' => false,
        // ]);

        // Notification::create([
        //     'user_id' => $healthcare2->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'New Accident Report',
        //     'message' => 'A new drowning accident report has been submitted.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $drowningAccident->id,
        //     'read' => false,
        // ]);

        // Notification::create([
        //     'user_id' => $emergency1->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'Urgent: New Accident Report',
        //     'message' => 'A critical severity drowning accident has been reported.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $drowningAccident->id,
        //     'read' => false,
        // ]);

        // Notification::create([
        //     'user_id' => $emergency2->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'Urgent: New Accident Report',
        //     'message' => 'A critical severity drowning accident has been reported.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $drowningAccident->id,
        //     'read' => false,
        // ]);

        // Notification::create([
        //     'user_id' => $admin->id,
        //     'type' => 'accident_report_submitted',
        //     'title' => 'New Accident Report',
        //     'message' => 'A new accident report has been submitted.',
        //     'notifiable_type' => AccidentReport::class,
        //     'notifiable_id' => $drowningAccident->id,
        //     'read' => false,
        // ]);

        // // Notification for fracture resolved
        // Notification::create([
        //     'user_id' => $reporter2->id,
        //     'type' => 'emergency_resolved',
        //     'title' => 'Emergency Resolved',
        //     'message' => 'Emergency response status has been updated to: resolved.',
        //     'notifiable_type' => EmergencyDispatch::class,
        //     'notifiable_id' => $dispatch3->id,
        //     'read' => true,
        //     'read_at' => now()->subDays(1),
        // ]);

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Created users:');
        $this->command->info('  - Admin: admin@firstaid.com (password: password)');
        $this->command->info('  - Healthcare Professional 1: sarah.johnson@firstaid.com (password: password)');
        $this->command->info('  - Healthcare Professional 2: michael.chen@firstaid.com (password: password)');
        $this->command->info('  - Emergency Team 1: emergency.team@firstaid.com (password: password)');
        $this->command->info('  - Emergency Team 2: john.doe@firstaid.com (password: password)');
        $this->command->info('  - Reporter 1: john.reporter@firstaid.com (password: password)');
        $this->command->info('  - Reporter 2: jane.citizen@firstaid.com (password: password)');
        $this->command->info('  - Reporter 3: bob.smith@firstaid.com (password: password)');
        $this->command->info('');
    }
}
