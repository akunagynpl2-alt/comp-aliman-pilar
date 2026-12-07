<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\WhatsappNumber;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $query = Portfolio::active()->documented();

        if ($request->filled('jenis')) {
            $query->where('event_type', $request->jenis);
        }

        $portfolios = $query->paginate(9)->withQueryString();
        $eventTypes = Portfolio::query()
            ->whereRaw('is_active IS TRUE')
            ->whereHas('media', fn ($query) => $query
                ->whereIn('collection_name', ['cover', 'images']))
            ->whereNotNull('event_type')
            ->select('event_type')
            ->distinct()
            ->orderBy('event_type')
            ->pluck('event_type');

        SEOMeta::setTitle('Portofolio Event | Aliman Pilar Production');
        SEOMeta::setDescription('Lihat dokumentasi event yang telah dipublikasikan oleh Aliman Pilar Production. Konsultasikan kebutuhan perlengkapan acara Anda dengan tim kami.');

        return view('portfolio.index', compact('portfolios', 'eventTypes'));
    }

    public function show(Portfolio $portfolio)
    {
        abort_unless(
            $portfolio->is_active
                && ($portfolio->getFirstMedia('cover') || $portfolio->getFirstMedia('images')),
            404
        );

        $whatsappNumbers = WhatsappNumber::active()->get();
        $relatedPortfolios = Portfolio::active()->documented()
            ->where('event_type', $portfolio->event_type)
            ->where('id', '!=', $portfolio->id)
            ->take(3)->get();

        $title = ($portfolio->meta_title ?: $portfolio->title).' | Aliman Pilar Production';
        SEOMeta::setTitle($title);
        SEOMeta::setDescription($portfolio->meta_description ?: $portfolio->description);
        OpenGraph::setTitle($title);
        if ($portfolio->getFirstMedia('cover') || $portfolio->getFirstMedia('images')) {
            OpenGraph::addImage($portfolio->getCoverUrl('large'));
        }

        return view('portfolio.show', compact('portfolio', 'whatsappNumbers', 'relatedPortfolios'));
    }
}
