<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SpecialOrderInquiry;
use Illuminate\Http\Request;

class SpecialOrdersController extends Controller
{
    // ─────────────────────────────────────────────
    //  BULK ORDERS — Dynamic
    // ─────────────────────────────────────────────

    public function bulkIndex()
    {
        // Fetch active products with quantity prices (tiers) and primary image
        $products = Product::where('is_active', true)
            ->with([
                'category',
                'quantityPrices' => fn($q) => $q->where('is_active', true)->orderBy('quantity'),
                'images'         => fn($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')->limit(1),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function ($product) {
                // Build tiers from product_quantity_prices
                $tiers = $product->quantityPrices->map(fn($qp) => [
                    'min_qty'        => $qp->quantity,
                    'price_per_unit' => (float) $qp->price,
                ])->values()->toArray();

                // MOQ = smallest quantity tier, or product->moq
                $moq = $product->moq > 0
                    ? $product->moq
                    : ($product->quantityPrices->min('quantity') ?? 1);

                $product->computed_moq   = $moq;
                $product->computed_tiers = $tiers;
                $product->image_url      = $product->primary_image_url;
                $product->in_stock       = true; // Can be a stock field later
                return $product;
            });

        $faqs = [
            ['question' => 'What is the minimum order quantity (MOQ)?',
             'answer'   => 'MOQ varies by product. Each product card clearly shows its MOQ. Use our estimator to get real-time pricing.'],
            ['question' => 'How long does a bulk order take to deliver?',
             'answer'   => 'Standard turnaround is 3–7 business days after artwork approval. Rush orders are available at an additional cost.'],
            ['question' => 'Can I get a physical sample before placing a bulk order?',
             'answer'   => 'Yes! Use the "Request Sample Pack" button to receive curated physical samples of our materials and finishes.'],
            ['question' => 'Do you offer custom sizes and finishes?',
             'answer'   => 'Absolutely. Contact our bulk team for bespoke sizes, substrates, or finishing options not listed on the standard catalog.'],
            ['question' => 'How is the tiered pricing calculated?',
             'answer'   => 'Simply select your product, choose quantity on the estimator, and the per-unit price and total are calculated in real time based on your tier.'],
            ['question' => 'What payment methods are accepted for bulk orders?',
             'answer'   => 'We accept all major credit/debit cards, UPI, NEFT/RTGS, and offer Net-30 invoicing for pre-approved business accounts.'],
        ];

        return view('pages.bulk_orders', compact('products', 'faqs'));
    }

    public function bulkSample(Request $request)
    {
        SpecialOrderInquiry::create([
            'type'          => 'bulk_sample',
            'contact_name'  => $request->get('name', 'Guest'),
            'business_email'=> $request->get('email', 'no-reply@zivaprint.com'),
            'phone'         => $request->get('phone'),
            'status'        => 'new',
        ]);

        return back()->with('success', 'Your sample pack request has been submitted! We will ship it within 2 business days.');
    }

    public function bulkQuote(Request $request)
    {
        $request->validate([
            'contact_name'   => 'required|string|max:200',
            'business_email' => 'required|email',
            'phone'          => 'nullable|string|max:20',
            'product_id'     => 'required|exists:products,id',
            'quantity'       => 'required|integer|min:1',
        ]);

        SpecialOrderInquiry::create([
            'type'            => 'bulk_quote',
            'contact_name'    => $request->contact_name,
            'business_email'  => $request->business_email,
            'phone'           => $request->phone,
            'product_id'      => $request->product_id,
            'quantity'        => $request->quantity,
            'project_description' => $request->project_description,
            'status'          => 'new',
        ]);

        return back()->with('success', 'Your quote request has been submitted! Our team will reach out within 4 business hours.');
    }

    // ─────────────────────────────────────────────
    //  CORPORATE ORDERS — Dynamic
    // ─────────────────────────────────────────────

    public function corporateIndex()
    {
        $faqs = [
            ['question' => 'How do I set up a corporate account?',
             'answer'   => 'Fill out the corporate inquiry form above. Our sales team will review your details and set up a tailored account with your pricing structure within 24 hours.'],
            ['question' => 'What are your Net-30 payment terms?',
             'answer'   => 'Qualified corporate accounts receive a 30-day payment window from date of invoice. Approval is subject to credit verification.'],
            ['question' => 'Can we get a dedicated account manager?',
             'answer'   => 'Yes. Every corporate account with a monthly volume of ₹50,000+ receives a dedicated Senior Account Executive as their single point of contact.'],
            ['question' => 'Do you support multi-location delivery?',
             'answer'   => 'Absolutely. We can ship orders to multiple locations across India from a single purchase order, with itemized delivery reporting.'],
            ['question' => 'Is brand confidentiality guaranteed?',
             'answer'   => 'Yes. All corporate clients can sign an NDA. Your brand assets and designs are never shared or reused without explicit written consent.'],
            ['question' => 'What is the typical onboarding timeline?',
             'answer'   => 'From form submission to first order placement typically takes 2–3 business days, including consultation, pricing proposal, and account setup.'],
        ];

        return view('pages.corporate_orders', compact('faqs'));
    }

    public function corporateInquiry(Request $request)
    {
        $request->validate([
            'company_name'        => 'required|string|max:200',
            'contact_name'        => 'required|string|max:200',
            'business_email'      => 'required|email',
            'phone'               => 'nullable|string|max:20',
            'monthly_volume'      => 'nullable|string|max:100',
            'billing_address'     => 'nullable|string|max:500',
            'project_description' => 'nullable|string|max:2000',
        ]);

        SpecialOrderInquiry::create([
            'type'                => 'corporate',
            'company_name'        => $request->company_name,
            'contact_name'        => $request->contact_name,
            'business_email'      => $request->business_email,
            'phone'               => $request->phone,
            'monthly_volume'      => $request->monthly_volume,
            'billing_address'     => $request->billing_address,
            'project_description' => $request->project_description,
            'status'              => 'new',
        ]);

        return back()->with('success', 'Thank you, ' . $request->contact_name . '! Your corporate inquiry has been submitted. Our team will contact you at ' . $request->business_email . ' within 4 business hours.');
    }

    public function corporateBrochure()
    {
        return back()->with('info', 'The corporate brochure PDF will be available for download shortly.');
    }

    // ─────────────────────────────────────────────
    //  CUSTOMIZE ORDERS — Dynamic
    // ─────────────────────────────────────────────

    public function customizeIndex(Request $request)
    {
        // Load all active categories that have products
        $categories = Category::where('is_active', true)
            ->whereHas('products', fn($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Base query for active products
        $query = Product::where('is_active', true)
            ->with([
                'category',
                'images' => fn($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')->limit(1),
            ])
            ->orderBy('sort_order')
            ->orderBy('name');

        // Filter by category slug if provided
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $products = $query->get()->map(function ($product) {
            $product->image_url = $product->primary_image_url;
            return $product;
        });

        $totalProducts   = Product::where('is_active', true)->count();
        $hasMoreProducts = false;

        return view('pages.customize_orders', compact('products', 'categories', 'totalProducts', 'hasMoreProducts'));
    }
}
