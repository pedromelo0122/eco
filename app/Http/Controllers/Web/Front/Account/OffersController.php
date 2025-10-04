<?php

namespace App\Http\Controllers\Web\Front\Account;

use App\Http\Requests\Front\Post\UpdateOfferStatusRequest;
use App\Models\PostOffer;
use App\Notifications\PostOfferStatusUpdated;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OffersController extends AccountBaseController
{
        public function __construct(UserService $userService)
        {
                parent::__construct($userService);
        }

        public function index(): View
        {
                $authUser = auth()->user();

                $offers = PostOffer::query()
                        ->with(['post', 'buyer'])
                        ->whereHas('post', function ($query) use ($authUser) {
                                $query->where('user_id', $authUser?->getAuthIdentifier());
                        })
                        ->orderByDesc('created_at')
                        ->get();

                return view('front.account.offers.index', [
                        'offers'   => $offers,
                        'authUser' => $authUser,
                ]);
        }

        public function accept(UpdateOfferStatusRequest $request, PostOffer $offer): RedirectResponse
        {
                $request->validated();

                return $this->updateOfferStatus($request, $offer, PostOffer::STATUS_ACCEPTED);
        }

        public function reject(UpdateOfferStatusRequest $request, PostOffer $offer): RedirectResponse
        {
                $request->validated();

                return $this->updateOfferStatus($request, $offer, PostOffer::STATUS_REJECTED);
        }

        protected function updateOfferStatus(UpdateOfferStatusRequest $request, PostOffer $offer, string $status): RedirectResponse
        {
                if (!$offer->isPending()) {
                        flash(t('offer_status_already_processed'))->warning();

                        return redirect()->route('account.offers.index');
                }

                $offer->fill([
                        'status'             => $status,
                        'status_changed_by'  => $request->user()?->getAuthIdentifier(),
                ])->save();

                $offer->loadMissing(['buyer', 'post']);

                if ($offer->buyer) {
                        $offer->buyer->notify(new PostOfferStatusUpdated($offer));
                }

                flash(t('offer_status_updated'))->success();

                return redirect()->route('account.offers.index');
        }
}