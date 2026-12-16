@extends('layouts.email_layout')

@section('content')
<div style="font-size: 15px; color: #333; line-height: 1.6;">
    <p>Dear Valued Customer,</p>
    
    <p>Please find attached your official invoice for Order <strong>#{{ $order->order }}</strong> placed on {{ $order->created }}.</p>
    
    <p>Thank you for shopping with <strong>Al-Saadi Shop</strong>. We appreciate your business and hope you are satisfied with your purchase.</p>
    
    <p>Best regards,<br>
    <strong>Al-Saadi Shop Team</strong></p>
</div>@stop
