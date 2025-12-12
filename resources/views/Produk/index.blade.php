<div>
    <h1>Daftar Produk</h1>
</div>
<table>
    <tr>
        <td>No</td>
        <td>Nama</td>
        <td>Kategori</td>
        <td>Qty</td>
        <td>Harga Beli</td>
        <td>Harga Jual</td>
    </tr>
    @foreach($produks as $key =>$p)
        <tr>
            <td>{{$key+1}}</td>
            <td>{{$p->nama}}</td>
            <td>{{$p->nama}}</td>
        </tr>
</table>

    <a htef="{{url('/produk"