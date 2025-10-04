{{--
 * LaraClassifier - Classified Ads Web Application
 * Copyright (c) BeDigit. All Rights Reserved
 *
 * Website: https://laraclassifier.com
 * Author: Mayeul Akpovi (BeDigit - https://bedigit.com)
 *
 * LICENSE
 * -------
 * This software is provided under a license agreement and may only be used or copied
 * in accordance with its terms, including the inclusion of the above copyright notice.
 * As this software is sold exclusively on CodeCanyon,
 * please review the full license details here: https://codecanyon.net/licenses/standard
 --}}
@php use App\Models\PostOffer; @endphp
@extends('front.layouts.master')

@section('content')
        @include('front.common.spacer')
        <div class="main-container">
                <div class="container">
                        <div class="row">

                                @include('flash::message')

                                <div class="col-md-3">
                                        @include('front.account.partials.sidebar')
                                </div>

                                <div class="col-md-9">
                                        <div class="container border rounded bg-body-tertiary p-4 p-lg-3 p-md-2">
                                                <h3 class="fw-bold border-bottom pb-3 mb-3">
                                                        <i class="fa-solid fa-handshake-simple"></i> {{ t('offers') }}
                                                </h3>

                                                <p class="text-muted">{{ t('offers_actions_help') }}</p>

                                                @php
                                                        $statusColors = [
                                                                PostOffer::STATUS_PENDING   => 'warning',
                                                                PostOffer::STATUS_ACCEPTED  => 'success',
                                                                PostOffer::STATUS_REJECTED  => 'danger',
                                                                PostOffer::STATUS_CANCELLED => 'secondary',
                                                        ];
                                                @endphp

                                                @if ($offers->isEmpty())
                                                        <p class="mb-0 text-muted">{{ t('no_offers_found') }}</p>
                                                @else
                                                        <div class="table-responsive">
                                                                <table class="table table-striped align-middle">
                                                                        <thead>
                                                                                <tr>
                                                                                        <th scope="col">{{ t('Listing') }}</th>
                                                                                        <th scope="col">{{ t('Buyer') }}</th>
                                                                                        <th scope="col">{{ t('status') }}</th>
                                                                                        <th scope="col">{{ t('Date') }}</th>
                                                                                        <th scope="col" class="text-end">{{ t('action') }}</th>
                                                                                </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                                @foreach ($offers as $offer)
                                                                                        @php
                                                                                                $isSeller = optional($offer->post)->user_id === optional($authUser)->getAuthIdentifier();
                                                                                                $statusColor = $statusColors[$offer->status] ?? 'secondary';
                                                                                                $statusLabel = t('offer_status_' . $offer->status);
                                                                                                $postTitle = optional($offer->post)->title ?? t('post_not_found');
                                                                                                $buyerName = optional($offer->buyer)->name ?? t('user_not_found');
                                                                                                $offerDate = optional($offer->created_at)->format('Y-m-d H:i');
                                                                                        @endphp
                                                                                        <tr>
                                                                                                <td class="fw-semibold">{{ $postTitle }}</td>
                                                                                                <td>{{ $buyerName }}</td>
                                                                                                <td>
                                                                                                        <span class="badge text-bg-{{ $statusColor }}">{{ $statusLabel }}</span>
                                                                                                </td>
                                                                                                <td>{{ $offerDate }}</td>
                                                                                                <td class="text-end">
                                                                                                        @if ($isSeller && $offer->isPending())
                                                                                                                <div class="d-flex gap-2 justify-content-end">
                                                                                                                        <form action="{{ route('account.offers.accept', $offer) }}" method="POST">
                                                                                                                                @csrf
                                                                                                                                @method('PATCH')
                                                                                                                                <input type="hidden" name="status" value="{{ PostOffer::STATUS_ACCEPTED }}">
                                                                                                                                <button type="submit"
                                                                                                                                        class="btn btn-sm btn-success"
                                                                                                                                        data-bs-toggle="tooltip"
                                                                                                                                        title="{{ t('offer_accept_tooltip') }}"
                                                                                                                                >
                                                                                                                                        <i class="fa-solid fa-check"></i> {{ t('offer_accept_action') }}
                                                                                                                                </button>
                                                                                                                        </form>
                                                                                                                        <form action="{{ route('account.offers.reject', $offer) }}" method="POST" onsubmit="return confirm('{{ t('are_you_sure') }}');">
                                                                                                                                @csrf
                                                                                                                                @method('DELETE')
                                                                                                                                <input type="hidden" name="status" value="{{ PostOffer::STATUS_REJECTED }}">
                                                                                                                                <button type="submit"
                                                                                                                                        class="btn btn-sm btn-outline-danger"
                                                                                                                                        data-bs-toggle="tooltip"
                                                                                                                                        title="{{ t('offer_reject_tooltip') }}"
                                                                                                                                >
                                                                                                                                        <i class="fa-solid fa-xmark"></i> {{ t('offer_reject_action') }}
                                                                                                                                </button>
                                                                                                                        </form>
                                                                                                                </div>
                                                                                                        @else
                                                                                                                <span class="text-muted">&mdash;</span>
                                                                                                        @endif
                                                                                                </td>
                                                                                        </tr>
                                                                                @endforeach
                                                                        </tbody>
                                                                </table>
                                                        </div>
                                                @endif
                                        </div>
                                </div>
                        </div>
                </div>
        </div>
@endsection