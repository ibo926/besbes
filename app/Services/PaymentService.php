<?php
namespace App\Services;

use App\Models\Order;
use App\Models\User;

/**
 * Payment processing service (Manual/Bank transfer)
 */
class PaymentService
{
    public function createOrder($userId, $packageId, $amount)
    {
        $orderModel = new Order();

        $orderId = $orderModel->create([
            'user_id' => $userId,
            'package_id' => $packageId,
            'amount' => $amount,
            'currency' => 'TRY',
            'status' => 'pending',
            'payment_method' => 'manual',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $orderId;
    }

    public function processManualPayment($orderId, $receiptPath)
    {
        $orderModel = new Order();
        $order = $orderModel->find($orderId);

        if (!$order) {
            return false;
        }

        $orderModel->update($orderId, [
            'receipt_path' => $receiptPath,
            'status' => 'pending_approval',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Notify admin
        // TODO: Send email to admin

        return true;
    }

    public function approvePayment($orderId)
    {
        $orderModel = new Order();
        $order = $orderModel->find($orderId);

        if (!$order || $order['status'] === 'paid') {
            return false;
        }

        // Update order status
        $orderModel->update($orderId, [
            'status' => 'paid',
            'paid_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Apply package to user
        $this->applyPackage($order['user_id'], $order['package_id']);

        return true;
    }

    private function applyPackage($userId, $packageId)
    {
        $userModel = new User();
        $user = $userModel->find($userId);

        // Get package details
        $db = \App\Core\DB::getInstance();
        $package = $db->fetchOne('SELECT * FROM packages WHERE id = ?', [$packageId]);

        if (!$package) {
            return false;
        }

        // Update user package info
        $userModel->update($userId, [
            'package_id' => $packageId,
            'listings_remaining' => ($user['listings_remaining'] ?? 0) + $package['listings_limit'],
            'featured_remaining' => ($user['featured_remaining'] ?? 0) + $package['featured_limit'],
            'package_expires_at' => date('Y-m-d H:i:s', strtotime('+' . $package['duration_days'] . ' days'))
        ]);

        return true;
    }

    public function rejectPayment($orderId, $reason = '')
    {
        $orderModel = new Order();

        $orderModel->update($orderId, [
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return true;
    }
}
