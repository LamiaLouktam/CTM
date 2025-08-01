@php
    use Carbon\Carbon;

    $iconsHeader = [
        public_path('images/icon_1.png'),
        public_path('images/icon_2.png'),
        public_path('images/icon_3.png'),
    ];
    $iconsSquare = [
        public_path('images/icon_square_2.png'),
        public_path('images/icon_square_3.png'),
        public_path('images/icon_square_5.png'),
    ];

    $isFBP8 = $data->type === 'FBP8';
    $count = $isFBP8 ? 2 : 3;

    function formatDate($date) {
        return Carbon::parse($date)->format('d/m/Y H:i:s');
    }
@endphp

<div style="font-family: Arial, sans-serif; padding: 15px;">
    @for ($index = 0; $index < $count; $index++)
        <div style="margin-bottom: 50px; page-break-inside: avoid; font-size: 12px;">
            <hr style="border: 1px dashed #ccc; margin-bottom: 10px;" />

            {{-- En-tête --}}
            <table style="width: 70%; margin-bottom: 8px; border-collapse: collapse; font-size: 12px;">
                <tr>
                    @if (!$isFBP8)
                        <td style="width: 60px;">
                            <img src="{{ public_path('images/logo-ctm.svg') }}" alt="Logo" style="height: 35px;" />
                        </td>
                    @endif
                    <td style="text-align: right;">
                        @if (!$isFBP8)
                            <span style="margin-right: 10px;">{{ $data->site_code ?? 'N/A' }}</span>
                        @endif
                        <img src="{{ $iconsHeader[$index] }}" alt="Icone {{ $index }}" style="height: 20px; vertical-align: middle; margin-right: 5px;" />
                        <strong>Bon N° :</strong> {{ $data->code_delivery }}
                    </td>
                </tr>
            </table>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    {{-- Colonne 1 : Rectangle --}}
                    <td style="width: 75%; vertical-align: top; padding-right: 6px;">
                        <div style="
                            border: 1px solid #ccc;
                            border-radius: 6px;
                            padding: 6px;
                            background-image: url('{{ public_path('images/rayures.png') }}');
                            background-repeat: repeat;
                            background-size: auto;
                            font-size: 11px;
                        ">
                        <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    @if ($isFBP8)
                                        <td><strong>Véhicule :</strong> {{ $data->external_vehicle_registration ?? 'N/A' }}</td>
                                    @endif
                                    <td style="text-align: right;"><strong>Date :</strong> {{ formatDate($data->dateTimeDelivery) }}</td>
                                </tr>
                            </table>

                            @if (!$isFBP8)
                                <table style="width: 100%; margin-top: 6px; border-collapse: collapse;">
                                    <tr>
                                        <td><strong>Client :</strong> {{ $data->customer->code ?? 'N/A' }}</td>
                                        <td style="text-align: right;">Menara Prefa</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><strong>Chantier :</strong> {{ $data->construction_site ?? 'N/A' }}</td>
                                    </tr>
                                    <tr style="font-weight: bold;">
                                        <td><strong>Chauffeur :</strong> {{ $data->driver->matricule ?? 'N/A' }}</td>
                                        <td>
                                            <strong>Véhicule :</strong> {{ $data->vehicle->matricule ?? 'N/A' }} &nbsp;
                                            <strong>Capacité :</strong> {{ $data->vehicle->capacity ?? 'N/A' }}
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        </div>

                        {{-- Tableau des produits --}}
                        <table style="width: 100%; margin-top: 6px; border-collapse: collapse; font-size: 11px;">
                            <thead>
                            <tr style="background-color: #f0f0f0;">
                                <th style="border: 1px solid #ccc; padding: 4px;">Article</th>
                                <th style="border: 1px solid #ccc; padding: 4px;">Désignation</th>
                                <th style="border: 1px solid #ccc; padding: 4px;">Quantité</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if ($data->products && count($data->products) > 0)
                                @foreach ($data->products as $prod)
                                    <tr>
                                        <td style="border: 1px solid #ccc; padding: 4px;">{{ $prod->code }}</td>
                                        <td style="border: 1px solid #ccc; padding: 4px;">{{ $prod->description }}</td>
                                        <td style="border: 1px solid #ccc; padding: 4px;">{{ number_format($prod->pivot->quantite_produit ?? 0, 2) }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: 4px;">Aucun produit</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </td>

                    <td style="width: 2px; vertical-align: top; border-left: 1px dashed #999;">&nbsp;</td>

                    {{-- Colonne 2 : Carré --}}
                    <td style="width: 25%; vertical-align: top; text-align: center;">
                        <div style="text-align: right; margin-bottom: 3px;">
                            <strong>//</strong> {{ $data->print_count ?? 0 }}
                        </div>
                        <div style="border: 1px solid #ccc; border-radius: 6px; padding: 6px; font-size: 11px;">
                            <div>{{ $data->code_delivery }}</div>
                            <div style="margin: 5px 0;">
                                <img src="{{ $iconsSquare[$index] }}" alt="Carré {{ $index }}" style="height: 30px;" />
                            </div>
                            <div>{{ formatDate($data->dateTimeDelivery) }}</div>

                            @if ($data->products && count($data->products) > 0)
                                <div style="margin-top: 5px;">
                                    @foreach ($data->products as $p)
                                        <div style="margin-bottom: 4px;">
                                            <span style="border: 1px solid #ccc; padding: 2px 6px; border-radius: 3px; margin-right: 4px;">
                                                {{ $p->code }}
                                            </span>
                                            <span style="border: 1px solid #ccc; padding: 2px 6px; border-radius: 3px;">
                                                {{ number_format($p->pivot->quantite_produit ?? 0, 2) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Matricules --}}
                        <div style="margin-top: 4px; font-size: 10px;">
                            @if ($isFBP8)
                                {{ $data->external_vehicle_registration ?? 'N/A' }}
                            @else
                                <div style="display: flex; justify-content: center; gap: 5px;">
                                    <span>{{ $data->driver->matricule ?? 'N/A' }}</span>
                                    <span>{{ $data->vehicle->matricule ?? 'N/A' }}</span>
                                </div>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    @endfor
</div>
