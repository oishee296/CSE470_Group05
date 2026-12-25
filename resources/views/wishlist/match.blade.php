<p>
    <strong>Available quantity:</strong>
    {{ $donationItem->available_quantity }}
    {{ $donationItem->unit }}
</p>

<form method="POST"
      action="{{ route('wishlists.items.match.store', $item->id) }}">
    @csrf

    <input type="hidden"
           name="donation_item_id"
           value="{{ $donationItem->id }}">

    <label for="quantity">Quantity to allocate:</label>

    <input type="number"
           name="quantity"
           id="quantity"
           min="1"
           max="{{ min($donationItem->available_quantity, $item->remaining_quantity) }}"
           required>

    <button type="submit" class="btn btn-primary">
        Match Donation
    </button>
</form>