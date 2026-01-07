<?php
namespace App\Form;

use App\Entity\DemandeRdv;
use App\Enum\TypePrestation;
use App\Enum\Specialite;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;

class DemandeRdvType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options):void
    {
        $builder
            ->add('dateRdv', DateType::class, [
                'widget' => 'single_text'
            ])
            ->add('typePrestation', ChoiceType::class, [
                'choices' => TypePrestation::cases(),
                'choice_label' => fn($c) => $c->value,
                'choice_value' => fn($c) => $c?->name,
            ])
            ->add('specialite', ChoiceType::class, [
                'choices' => Specialite::cases(),
                'choice_label' => fn($c) => $c->value,
                'choice_value' => fn($c) => $c?->name,
            ]);
    }
}
