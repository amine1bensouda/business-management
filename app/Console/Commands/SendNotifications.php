<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotificationService;

class SendNotifications extends Command
{
    protected $signature = 'notifications:send {--type=all : Type de notification (all, low-stock, overdue, pending, daily)}';
    protected $description = 'Envoie les notifications automatiques du système';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $type = $this->option('type');

        $this->info('Envoi des notifications...');

        switch ($type) {
            case 'low-stock':
                $this->notificationService->checkLowStock();
                $this->info('Notifications de stock faible envoyées');
                break;

            case 'overdue':
                $this->notificationService->checkOverdueInvoices();
                $this->info('Notifications de factures en retard envoyées');
                break;

            case 'pending':
                $this->notificationService->checkPendingOrders();
                $this->info('Notifications de commandes en attente envoyées');
                break;

            case 'daily':
                $this->notificationService->sendDailyReport();
                $this->info('Rapport quotidien envoyé');
                break;

            case 'all':
            default:
                $this->notificationService->sendAllNotifications();
                $this->info('Toutes les notifications ont été envoyées');
                break;
        }

        $this->info('Notifications envoyées avec succès !');
    }
}


