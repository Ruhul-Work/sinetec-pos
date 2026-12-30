<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cost &amp; Pricing Sheet · {{ $batch->batch_no }}</title>
  <link rel="stylesheet" href="{{ asset('theme/admin/assets/css/custom.css') }}?v=20261203.3">
</head>
<body class="assembly-cost-sheet">
  @php
    $product = $batch->bom?->finishedProduct;
    $number = fn ($value) => $value === null ? '—' : number_format((float) $value, 3);
  @endphp

  <main>
    <nav class="cost-sheet-actions" aria-label="Report actions">
      <a href="{{ $backUrl ?? route('production.product-assemblies.show', $batch) }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="m12 19-7-7 7-7M5 12h14" />
        </svg>
        {{ isset($backUrl) ? 'Back to Cost Sheets' : 'Back to Assembly' }}
      </a>
      <div class="cost-sheet-output-actions">
        <a href="{{ $downloadUrl }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5" />
          </svg>
          Download CSV
        </a>
        <button type="button" onclick="window.print()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M6 8V3h12v5M6 17H3V8h18v9h-3M6 14h12v7H6zM17 11h1" />
          </svg>
          Print Sheet
        </button>
      </div>
    </nav>

    <header class="cost-sheet-header">
      <h1>Cost &amp; Pricing Sheet</h1>
      <h2>{{ $product?->name ?? 'Finished Product' }}</h2>
      <dl>
        <div>
          <dt>Product SKU</dt>
          <dd>{{ $product?->product_code ?? '—' }}</dd>
        </div>
        <div>
          <dt>Production Ref.</dt>
          <dd>{{ $batch->batch_no }}</dd>
        </div>
        <div>
          <dt>Recipe Version</dt>
          <dd>{{ $batch->bom?->version ?? '—' }}</dd>
        </div>
        <div>
          <dt>Assembly Date</dt>
          <dd>{{ $batch->assembly_date->format('d M Y') }}</dd>
        </div>
        <div>
          <dt>Branch</dt>
          <dd>{{ $batch->branch?->name ?? '—' }}</dd>
        </div>
        <div>
          <dt>Good Output</dt>
          <dd>{{ $number($batch->good_quantity) }} {{ $sheet['output_unit'] }}</dd>
        </div>
      </dl>
    </header>

    <div class="cost-sheet-table-wrap">
      <table class="cost-sheet-table">
        <caption>Cost breakdown in BDT</caption>
        <thead>
          <tr>
            <th scope="col">Item or Cost</th>
            <th scope="col">Source</th>
            <th scope="col">Unit</th>
            <th scope="col" class="cost-sheet-number">Unit Cost</th>
            <th scope="col" class="cost-sheet-number">Quantity</th>
            <th scope="col" class="cost-sheet-number">Amount</th>
          </tr>
        </thead>
        @foreach ($sheet['sections'] as $section)
          <tbody>
            <tr class="cost-sheet-section">
              <th scope="rowgroup" colspan="6">{{ $section['label'] }}</th>
            </tr>
            @forelse ($section['rows'] as $row)
              <tr>
                <td>
                  {{ $row['label'] }}
                  @if (filled($row['note'] ?? null))
                    <small>{{ $row['note'] }}</small>
                  @endif
                </td>
                <td>{{ $row['source'] }}</td>
                <td>{{ $row['unit'] ?? '—' }}</td>
                <td class="cost-sheet-number">{{ $number($row['rate']) }}</td>
                <td class="cost-sheet-number">{{ $number($row['quantity']) }}</td>
                <td class="cost-sheet-number">{{ $number($row['amount']) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6">No costs recorded in this section.</td>
              </tr>
            @endforelse
            <tr class="cost-sheet-subtotal">
              <th scope="row" colspan="5">Section Total</th>
              <td class="cost-sheet-number"><strong>{{ $number($section['total']) }}</strong></td>
            </tr>
          </tbody>
        @endforeach
      </table>
    </div>

    <section class="cost-sheet-summary" aria-labelledby="costSheetTotals">
      <h2 id="costSheetTotals">Totals and Pricing</h2>
      <dl>
        <div>
          <dt>Production Cost Subtotal</dt>
          <dd>{{ $number($sheet['production_total']) }}</dd>
        </div>
        <div>
          <dt>Stock Cost at Completion</dt>
          <dd>{{ $number($sheet['stock_cost']) }}</dd>
        </div>
        <div>
          <dt>Grand Total Cost</dt>
          <dd>{{ $number($sheet['total']) }}</dd>
        </div>
        <div>
          <dt>Cost per Good Output Unit</dt>
          <dd>{{ $number($sheet['cost_per_unit']) }}</dd>
        </div>
        <div>
          <dt>MRP per Unit</dt>
          <dd>{{ $number($sheet['prices']['mrp']) }}</dd>
        </div>
        <div>
          <dt>MRP for Good Output</dt>
          <dd>{{ $number($sheet['mrp_total']) }}</dd>
        </div>
        <div>
          <dt>DP per Unit</dt>
          <dd>{{ $number($sheet['prices']['dp']) }}</dd>
        </div>
        <div>
          <dt>DP for Good Output</dt>
          <dd>{{ $number($sheet['dp_total']) }}</dd>
        </div>
        <div>
          <dt>Estimated Gain at DP</dt>
          <dd>{{ $number($sheet['net_gain']) }}</dd>
        </div>
        <div>
          <dt>Estimated Gain Margin</dt>
          <dd>{{ $sheet['net_gain_percent'] === null ? '—' : $number($sheet['net_gain_percent']).'%' }}</dd>
        </div>
      </dl>
      <p>MRP uses the retail price. DP uses the wholesale price. Gain compares DP revenue with the production cost.</p>
      @if ($sheet['uses_current_prices'])
        <p>This older entry uses prices currently set on the product.</p>
      @endif
    </section>
  </main>
</body>
</html>
