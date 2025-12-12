<div>
     <form action="{{ url('produk/store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama produk" required>
            </div>

            <div class="form-group">
                <label for="id_kategori">Kategori</label>
                <input type="number" id="id_kategori" name="id_kategori" placeholder="ID Kategori" required>
            </div>

            <div class="form-group">
                <label for="qty">Quantity</label>
                <input type="number" id="qty" name="qty" value="0" placeholder="Jumlah stok" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="harga_beli">Harga Beli</label>
                    <input type="number" id="harga_beli" name="harga_beli" placeholder="0" required>
                </div>

                <div class="form-group">
                    <label for="harga_jual">Harga Jual</label>
                    <input type="number" id="harga_jual" name="harga_jual" placeholder="0" required>
                </div>
            
            <button type ="submit">simpan</button>
            </div>
     </form>
</div>