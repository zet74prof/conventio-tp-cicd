<?php

namespace App\Controller;

use Sensiolabs\GotenbergBundle\GotenbergPdfInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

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
}
