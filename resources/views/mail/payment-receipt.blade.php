Recibo de pagamento

Valor: R$ {{ number_format($payment->amount, 2, ',', '.') }}
Data: {{ optional($payment->payment_date)->format('d/m/Y') }}
Status: {{ $payment->status }}
Recibo emitido: {{ $payment->receipt_issued ? 'Sim' : 'Não' }}
EOF