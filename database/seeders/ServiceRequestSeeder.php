<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\ServiceUser;
use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Find or create dummy service user
        $user = ServiceUser::firstOrCreate(
            ['email' => 'mukesh2009@gmail.com'],
            [
                'name' => 'Mukesh Kumar',
                'phone' => '+1 (416) 555-0198',
                'phone_updates' => true,
                'company_name' => 'Mukesh Labeling & ID Solutions',
                'service_address' => '456 Tech Park Drive, Suite 200, Toronto, ON, M5V 2N2',
            ]
        );

        // 2. Find or create an admin for responses
        $admin = Admin::first();
        $adminId = $admin ? $admin->id : 1;
        $adminName = $admin ? $admin->name : 'Admin Support';

        // Helper to generate a unique ticket number
        $generateTicketNumber = function () {
            $year = date('Y');
            $count = ServiceTicket::where('ticket_number', 'like', 'TK-' . $year . '%')->count();
            $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
            return 'TK-' . $year . $sequence;
        };

        // 3. Create Ticket 1: Label Printer
        $ticket1Number = $generateTicketNumber();
        while (ServiceTicket::where('ticket_number', $ticket1Number)->exists()) {
            $ticket1Number = $generateTicketNumber();
        }

        $ticket1 = ServiceTicket::create([
            'ticket_number' => $ticket1Number,
            'service_user_id' => $user->id,
            'contact_name' => $user->name,
            'phone' => $user->phone,
            'phone_updates' => $user->phone_updates,
            'email' => $user->email,
            'company_name' => $user->company_name,
            'service_address' => $user->service_address,
            'subject' => 'Matica XL8300 - Feed Roller Jamming & Calibration Issues',
            'description' => 'Our Matica XL8300 retransfer card printer is experiencing frequent card jams at the entrance feed roller. The card stops halfway, and the LCD panel displays a "Card Jam 02" error. Additionally, we are receiving a "Retransfer Film Calibration Failed" warning. We have already tried cleaning the rollers with the official Matica cleaning kit, but the issue persists after printing 5-10 cards.',
            'product_name' => 'Matica XL8300 Retransfer Printer',
            'serial_number' => 'MXL8300-2026-9812A',
            'file_path' => null,
            'status' => 'In Progress',
        ]);

        // Ticket 1 Responses
        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket1->id,
            'sender_type' => 'user',
            'sender_id' => $user->id,
            'sender_name' => $user->name,
            'message' => 'Hello team, we are currently halted on our production run of student ID cards due to this issue. Please let us know if there is a quick calibration reset command we can run from the driver settings.',
        ]);

        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket1->id,
            'sender_type' => 'admin',
            'sender_id' => $adminId,
            'sender_name' => $adminName,
            'message' => 'Hi Mukesh, thanks for reporting. For the Retransfer Film Calibration error, please try to manually adjust the retransfer film sensor threshold via the Advanced Printer Properties panel (go to Properties > Device Settings > Sensor Calibration). We have also assigned our service technician, David, who is scheduled to visit your office tomorrow morning (Friday) between 9:00 AM and 11:30 AM to inspect the feed roller belt.',
        ]);

        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket1->id,
            'sender_type' => 'user',
            'sender_id' => $user->id,
            'sender_name' => $user->name,
            'message' => 'Thank you for the quick update! Friday morning works perfectly for us. We will adjust the sensor settings in the meantime and let you know if we can run any test prints.',
        ]);


        // 4. Create Ticket 2: Thermal Printer
        $ticket2Number = $generateTicketNumber();
        while (ServiceTicket::where('ticket_number', $ticket2Number)->exists()) {
            $ticket2Number = $generateTicketNumber();
        }

        $ticket2 = ServiceTicket::create([
            'ticket_number' => $ticket2Number,
            'service_user_id' => $user->id,
            'contact_name' => $user->name,
            'phone' => $user->phone,
            'phone_updates' => $user->phone_updates,
            'email' => $user->email,
            'company_name' => $user->company_name,
            'service_address' => $user->service_address,
            'subject' => 'CIM Thermal 2000/C - Burnt Out Printhead Elements',
            'description' => 'Our CIM Thermal 2000/C Plastic Card Embosser is showing a thin white vertical line across all printed cards. It appears one of the printhead heater elements has failed or is burnt out. The line is present in exactly the same position regardless of the card design or ribbon used. We need a replacement printhead or to schedule a repair service.',
            'product_name' => 'CIM THERMAL 2000/C Plastic Card Embosser',
            'serial_number' => 'CIM-T2K-77491-B',
            'file_path' => null,
            'status' => 'Open',
        ]);

        // Ticket 2 Responses
        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket2->id,
            'sender_type' => 'user',
            'sender_id' => $user->id,
            'sender_name' => $user->name,
            'message' => 'Is it possible to purchase the printhead assembly directly and have our on-site IT team install it, or does this require an authorized service technician to maintain the active hardware warranty?',
        ]);

        ServiceTicketResponse::create([
            'service_ticket_id' => $ticket2->id,
            'sender_type' => 'admin',
            'sender_id' => $adminId,
            'sender_name' => $adminName,
            'message' => 'Hi Mukesh, replacement of the printhead assembly on the CIM Thermal 2000/C requires precise mechanical alignment and voltage calibration to ensure proper heat distribution and avoid premature wear. Therefore, we highly recommend having one of our authorized technicians perform the installation to prevent voiding the active hardware warranty. We can send a quote for the replacement printhead and the service visit shortly.',
        ]);
    }
}
