<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentMethod>
 */
class PaymentMethodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            //
        ];
    }
    public function PaymentMethods()
    {
        return $this->state(new Sequence(
            ['payment_method' => 'Cards'],
            ['payment_method' => 'Alfamart'],
            ['payment_method' => 'Indomart'],
            ['payment_method' => 'OVO'],
            ['payment_method' => 'Paypal'],
            ['payment_method' => 'BRI'],
            ['payment_method' => 'BCA'],
            ['payment_method' => 'BNI'],
            ['payment_method' => 'CIMB Niaga'],
        ));
    }
}
