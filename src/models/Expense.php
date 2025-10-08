<?php
// src/models/Expense.php

class Expense
{
    public int $id;
    public int $category_id;
    public float $amount;
    public ?string $description;
    public string $spent_at; // YYYY-MM-DD
    public string $created_at;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? 0;
        $this->category_id = $data['category_id'];
        $this->amount = $data['amount'];
        $this->description = $data['description'] ?? null;
        $this->spent_at = $data['spent_at'];
        $this->created_at = $data['created_at'] ?? date('Y-m-d H:i:s');
    }
}
