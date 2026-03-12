@extends('layouts.dashboard')

@section('title','Tạo phiếu nhập')
@section('breadcrumb','Quản trị / Phiếu nhập')
@section('page_title','Tạo phiếu nhập')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Tạo phiếu nhập hàng</h3>
      <p class="card-sub">Chọn nhà cung cấp, tìm sản phẩm và thêm vào phiếu nhập</p>
    </div>
    <a class="btn" href="{{ route('purchases.index') }}">Quay lại</a>
  </div>

  <div class="card-body">
    @if($errors->any())
      <div style="margin-bottom:14px; color:#b91c1c; font-weight:700;">
        {{ $errors->first() }}
      </div>
    @endif

    <div class="card" style="box-shadow:none; margin-bottom:16px;">
      <div class="card-header">
        <div>
          <h3 class="card-title">Tra cứu sản phẩm</h3>
          <p class="card-sub">Tìm theo tên hoặc SKU rồi thêm vào phiếu nhập</p>
        </div>
      </div>

      <div class="card-body">
        <form method="GET" action="{{ route('purchases.create') }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin-bottom:16px;">
          <input class="input" style="width:220px" name="q" value="{{ $q ?? '' }}" placeholder="Tìm theo tên / SKU">

          <select class="input" style="width:220px" name="category">
            <option value="">-- Tất cả loại --</option>
            @foreach(($categories ?? []) as $c)
              <option value="{{ $c->id }}" {{ (string)($categoryId ?? '') === (string)$c->id ? 'selected' : '' }}>
                {{ $c->name }}
              </option>
            @endforeach
          </select>

          <button class="btn" type="submit">Tìm</button>
          <a class="btn" href="{{ route('purchases.create') }}">Reset</a>
        </form>

        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th style="width:120px">SKU</th>
                <th>Tên sản phẩm</th>
                <th style="width:160px">Loại</th>
                <th style="width:100px">Tồn hiện tại</th>
                <th style="width:120px">Số lượng</th>
                <th style="width:140px">Giá nhập</th>
                <th style="width:120px">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              @forelse($products as $product)
                <tr>
                  <td>{{ $product->sku }}</td>
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->category?->name }}</td>
                  <td>{{ $product->stock }}</td>
                  <td>
                    <input class="input" type="number" min="1" value="1" id="qty-{{ $product->id }}" style="width:90px">
                  </td>
                  <td>
                    <input class="input" type="number" min="0" value="{{ $product->price_buy ?? 0 }}" id="price-{{ $product->id }}" style="width:110px">
                  </td>
                  <td>
                    <button
                      class="btn btn-primary btn-sm"
                      type="button"
                      onclick="addPurchaseRow(
                        '{{ $product->id }}',
                        @js($product->name),
                        '{{ $product->price_buy ?? 0 }}'
                      )"
                    >
                      Thêm
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" style="text-align:center; padding:18px; color:#64748b;">
                    Không tìm thấy sản phẩm phù hợp.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <form method="POST" action="{{ route('purchases.store') }}" class="form" id="purchaseForm">
      @csrf

      <select class="input" name="supplier_id" required>
        <option value="">-- Chọn nhà cung cấp --</option>
        @foreach($suppliers as $supplier)
          <option value="{{ $supplier->id }}">{{ $supplier->name }} - {{ $supplier->phone }}</option>
        @endforeach
      </select>

      <input class="input" name="notes" placeholder="Ghi chú">

      <div class="card" style="box-shadow:none;">
        <div class="card-header">
          <div>
            <h3 class="card-title">Sản phẩm trong phiếu nhập</h3>
            <p class="card-sub">Danh sách sản phẩm bạn đã chọn</p>
          </div>
        </div>

        <div class="card-body">
          <div class="table-wrap">
            <table class="table">
              <thead>
                <tr>
                  <th>Tên sản phẩm</th>
                  <th style="width:140px">Giá nhập</th>
                  <th style="width:120px">Số lượng</th>
                  <th style="width:160px">Thành tiền</th>
                  <th style="width:120px">Hành động</th>
                </tr>
              </thead>
              <tbody id="purchaseItemsBody">
                <tr id="emptyRow">
                  <td colspan="5" style="text-align:center; padding:18px; color:#64748b;">
                    Chưa có sản phẩm nào trong phiếu nhập.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div id="hiddenInputs"></div>

          <div style="margin-top:18px; display:flex; justify-content:space-between; max-width:420px; margin-left:auto;">
            <span>Tổng tiền:</span>
            <strong id="totalAmountText">0đ</strong>
          </div>
        </div>
      </div>

      <button class="btn btn-primary" type="submit">Lưu phiếu nhập</button>
    </form>
  </div>
</div>

<script>
  const selectedProducts = {};

  function formatMoney(value) {
    return Number(value).toLocaleString('vi-VN');
  }

  function addPurchaseRow(productId, name) {
    const qtyInput = document.getElementById('qty-' + productId);
    const priceInput = document.getElementById('price-' + productId);

    const quantity = parseInt(qtyInput.value);
    const unitPrice = parseInt(priceInput.value);

    if (!quantity || quantity <= 0) {
      alert('Số lượng phải lớn hơn 0.');
      return;
    }

    if (unitPrice < 0 || isNaN(unitPrice)) {
      alert('Giá nhập không hợp lệ.');
      return;
    }

    selectedProducts[productId] = {
      productId: productId,
      name: name,
      quantity: quantity,
      unitPrice: unitPrice
    };

    renderPurchaseItems();
  }

  function updatePurchaseQuantity(productId, value) {
    const qty = parseInt(value);
    if (!qty || qty <= 0) return;

    selectedProducts[productId].quantity = qty;
    renderPurchaseItems();
  }

  function updatePurchasePrice(productId, value) {
    const price = parseInt(value);
    if (price < 0 || isNaN(price)) return;

    selectedProducts[productId].unitPrice = price;
    renderPurchaseItems();
  }

  function removePurchaseRow(productId) {
    delete selectedProducts[productId];
    renderPurchaseItems();
  }

  function renderPurchaseItems() {
    const tbody = document.getElementById('purchaseItemsBody');
    const hiddenInputs = document.getElementById('hiddenInputs');

    tbody.innerHTML = '';
    hiddenInputs.innerHTML = '';

    const items = Object.values(selectedProducts);

    if (items.length === 0) {
      tbody.innerHTML = `
        <tr id="emptyRow">
          <td colspan="5" style="text-align:center; padding:18px; color:#64748b;">
            Chưa có sản phẩm nào trong phiếu nhập.
          </td>
        </tr>
      `;
      updatePurchaseTotal();
      return;
    }

    items.forEach((item, index) => {
      const subtotal = item.quantity * item.unitPrice;

      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${item.name}</td>
        <td>
          <input class="input" type="number" min="0" value="${item.unitPrice}" style="width:110px"
            oninput="updatePurchasePrice('${item.productId}', this.value)">
        </td>
        <td>
          <input class="input" type="number" min="1" value="${item.quantity}" style="width:90px"
            oninput="updatePurchaseQuantity('${item.productId}', this.value)">
        </td>
        <td>${formatMoney(subtotal)}đ</td>
        <td>
          <button class="btn btn-danger btn-sm" type="button" onclick="removePurchaseRow('${item.productId}')">Xóa</button>
        </td>
      `;
      tbody.appendChild(row);

      hiddenInputs.insertAdjacentHTML('beforeend', `
        <div>
          <input type="hidden" name="products[${index}][product_id]" value="${item.productId}">
          <input type="hidden" name="products[${index}][quantity]" value="${item.quantity}">
          <input type="hidden" name="products[${index}][unit_price]" value="${item.unitPrice}">
        </div>
      `);
    });

    updatePurchaseTotal();
  }

  function updatePurchaseTotal() {
    const total = Object.values(selectedProducts).reduce((sum, item) => {
      return sum + (item.quantity * item.unitPrice);
    }, 0);

    document.getElementById('totalAmountText').innerText = formatMoney(total) + 'đ';
  }

  document.getElementById('purchaseForm').addEventListener('submit', function(e) {
    const hidden = document.getElementById('hiddenInputs');

    if (hidden.children.length === 0) {
      e.preventDefault();
      alert('Vui lòng thêm ít nhất một sản phẩm vào phiếu nhập.');
    }
  });
</script>
@endsection