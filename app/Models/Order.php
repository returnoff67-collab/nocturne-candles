<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const STATUS_AWAITING_REVIEW = 'awaiting_review';
    public const STATUS_NEEDS_CLARIFICATION = 'needs_clarification';
    public const STATUS_INVOICE_ISSUED = 'invoice_issued';
    public const STATUS_PARTIALLY_PAID = 'partially_paid';
    public const STATUS_PAID = 'paid';
    public const STATUS_IN_ASSEMBLY = 'in_assembly';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_OVERDUE = 'overdue';

    public const STATUS_LABELS = [
        self::STATUS_AWAITING_REVIEW => 'Awaiting review',
        self::STATUS_NEEDS_CLARIFICATION => 'Needs clarification',
        self::STATUS_INVOICE_ISSUED => 'Invoice issued',
        self::STATUS_PARTIALLY_PAID => 'Partially paid',
        self::STATUS_PAID => 'Paid',
        self::STATUS_IN_ASSEMBLY => 'In assembly / production',
        self::STATUS_SHIPPED => 'Shipped',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
        self::STATUS_OVERDUE => 'Overdue',
    ];

    protected $fillable = [
        'number',
        'user_id',
        'company_id',
        'customer_type',
        'status',
        'subtotal',
        'discount',
        'vat',
        'vat_rate',
        'shipping',
        'total',
        'currency',
        'delivery_method',
        'delivery_address',
        'desired_delivery_date',
        'warehouse_comment',
        'payment_method',
        'contact_name',
        'contact_phone',
        'comment',
        'internal_notes',
        'manager_id',
        'payment_due_at',
        'paid_amount',
        'carrier',
        'tracking_number',
        'waybill_number',
        'shipped_at',
        'completed_at',
        'overdue_reminded_at',
        'overdue_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'vat' => 'decimal:2',
            'vat_rate' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'desired_delivery_date' => 'date',
            'payment_due_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
            'overdue_reminded_at' => 'datetime',
            'overdue_notified_at' => 'datetime',
        ];
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function canClientCancel(): bool
    {
        return in_array($this->status, [
            self::STATUS_AWAITING_REVIEW,
            self::STATUS_NEEDS_CLARIFICATION,
        ], true);
    }

    public function isEditableByManager(): bool
    {
        return in_array($this->status, [
            self::STATUS_AWAITING_REVIEW,
            self::STATUS_NEEDS_CLARIFICATION,
        ], true);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderByDesc('created_at');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->orderByDesc('version');
    }

    public function activeInvoice(): HasOne
    {
        return $this->hasOne(Invoice::class)->where('status', Invoice::STATUS_ACTIVE)->latestOfMany('version');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderByDesc('paid_at');
    }
}
