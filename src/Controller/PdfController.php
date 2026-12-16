<?php

namespace App\Controller;

use App\Form\ConvertFileType;
use Sensiolabs\GotenbergBundle\GotenbergPdfInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\AsciiSlugger;

class PdfController extends AbstractController
{
    #[Route('/pdf/invoice', name: 'app_pdf_invoice')]
    public function invoice(GotenbergPdfInterface $gotenberg): Response
    {
        return $gotenberg->html()
            ->content('pdf/invoice.html.twig', [
                'invoice_number' => 'FACT-2026-001',
                'invoice_date' => new \DateTime(),
                'customer' => [
                    'name' => 'Acme Corp',
                    'address' => '42 rue de la Paix, 75002 Paris',
                    'email' => 'contact@acme.fr',
                ],
                'items' => [
                    ['name' => 'Prestation de developpement', 'qty' => 5, 'unit_price' => 600.00],
                    ['name' => 'Hebergement annuel', 'qty' => 1, 'unit_price' => 240.00],
                    ['name' => 'Maintenance mensuelle', 'qty' => 3, 'unit_price' => 150.00],
                ],
            ])
            ->generate()
            ->stream();
    }

    #[Route('/convert', name: 'app_pdf_convert')]
    public function convert(Request $request, GotenbergPdfInterface $gotenberg): Response
    {
        $form = $this->createForm(ConvertFileType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var \Symfony\Component\HttpFoundation\File\UploadedFile $file */
            $file = $form->get('file')->getData();

            $slugger = new AsciiSlugger();
            $basename = $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))->lower()->toString();
            $extension = strtolower($file->getClientOriginalExtension());

            // Le fichier uploadé est copié sous un nom sain dans un dossier temporaire
            // dédié : Gotenberg utilise le basename comme nom de pièce jointe.
            $tempDir = sys_get_temp_dir().'/gotenberg_'.uniqid();
            mkdir($tempDir);
            $tempPath = $tempDir.'/'.$basename.'.'.$extension;
            copy($file->getPathname(), $tempPath);

            try {
                return $gotenberg->office()
                    ->files($tempPath)
                    ->fileName($basename)
                    ->generate()
                    ->stream();
            } finally {
                @unlink($tempPath);
                @rmdir($tempDir);
            }
        }

        return $this->render('pdf/convert.html.twig', [
            'form' => $form,
        ]);
    }
}
