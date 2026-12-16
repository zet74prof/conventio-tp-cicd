<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class ConvertFileType extends AbstractType
{
    private const ALLOWED_EXTENSIONS = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('file', FileType::class, [
                'label' => 'Document à convertir',
                'help' => 'Formats acceptés : Word, Excel, PowerPoint et OpenDocument (max 20 Mo).',
                'constraints' => [
                    new NotBlank(message: 'Veuillez choisir un fichier.'),
                    new File(
                        maxSize: '20M',
                        maxSizeMessage: 'Le fichier est trop volumineux ({{ size }} {{ suffix }}). Maximum autorisé : {{ limit }} {{ suffix }}.',
                        extensions: self::ALLOWED_EXTENSIONS,
                        extensionsMessage: 'Ce type de fichier n\'est pas pris en charge ({{ extension }}). Formats acceptés : {{ extensions }}.',
                    ),
                ],
            ])
            ->add('convert', SubmitType::class, [
                'label' => 'Convertir en PDF',
            ])
        ;
    }
}
