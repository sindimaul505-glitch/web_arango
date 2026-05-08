<form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
@csrf

<h3>Meja</h3>
<input type="text" name="table_number" placeholder="Contoh: Meja 5" required>

<h3>Note</h3>
<textarea name="note" placeholder="Tambahan catatan..."></textarea>

<h3>Pembayaran</h3>
<select name="payment_method" id="payment">
    <option value="cod">COD</option>
    <option value="transfer">Transfer</option>
</select>

<div id="upload" style="display:none;">
    <label>Upload Bukti</label>
    <input type="file" name="bukti_pembayaran">
</div>

<button type="submit">Checkout</button>

</form>

<script>
document.getElementById('payment').addEventListener('change', function() {
    if (this.value === 'transfer') {
        document.getElementById('upload').style.display = 'block';
    } else {
        document.getElementById('upload').style.display = 'none';
    }
});
</script>