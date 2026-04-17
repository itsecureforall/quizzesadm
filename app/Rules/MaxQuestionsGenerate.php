<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use InvalidArgumentException;
use Throwable;
use TypeError;

class MaxQuestionsGenerate implements ValidationRule
{
    public function __construct(
        protected int $max_number,
        protected int $totalQuestions

    ) {
        if ($this->totalQuestions < 0) {
            throw new InvalidArgumentException('The $sum must be a value greater than 0.');
        }

    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $numberOfQuestionsPerLot = $this->totalQuestions / $this->max_number;

            if ($this->max_number > $this->totalQuestions)
            {
                $fail('Pas assez de questions disponibles pour générer les lots. Actuellement à '.$this->totalQuestions.' sur '.$this->max_number.' minimum.');
            }

            if ((int)$numberOfQuestionsPerLot < (int)$value)
            {
                $fail('Vous ne vouvez que generez un maximum de '.(int)$numberOfQuestionsPerLot.' lot');
            }

        }catch(Throwable $e){
            report($e);
        }
    }
}
