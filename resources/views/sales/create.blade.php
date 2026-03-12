@extends('layouts.dashboard')

@section('title','Lập hóa đơn')
@section('breadcrumb','Quản trị / Hóa đơn')
@section('page_title','Lập hóa đơn')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Lập hóa đơn bán hàng</h3>
      <p class="card-sub">Tìm sản phẩm, thêm vào hóa đơn, nhập SĐT khách và dùng điểm</p>
    </div>
    <a class="btn" href="{{ route('sales.index') }}">Quay lại</a>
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
          <p class="card-sub">Tìm theo tên hoặc SKU rồi thêm vào hóa đơn</p>
        </div>
      </div>

      <div class="card-body">
        <form method="GET" action="{{ route('sales.create') }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin-bottom:16px;">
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
          <a class="btn" href="{{ route('sales.create') }}">Reset</a>
        </form>

        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th style="width:120px">SKU</th>
                <th>Tên sản phẩm</th>
                <th style="width:160px">Loại</th>
                <th style="width:120px">Giá bán</th>
                <th style="width:100px">Tồn</th>
                <th style="width:120px">Số lượng</th>
                <th style="width:120px">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              @forelse($products as $product)
                <tr>
                  <td>{{ $product->sku }}</td>
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->category?->name }}</td>
                  <td>{{ number_format($product->price_sell, 0, ',', '.') }}đ</td>
                  <td>{{ $product->stock }}</td>
                  <td>
                    <input
                      class="input"
                      type="number"
                      min="1"
                      max="{{ $product->stock }}"
                      value="1"
                      id="qty-{{ $product->id }}"
                      style="width:90px"
                    >
                  </td>
                  <td>
                    <button
                      class="btn btn-primary btn-sm"
                      type="button"
                      onclick="addProductRow(
                        '{{ $product->id }}',
                        @js($product->name),
                        '{{ $product->price_sell }}',
                        '{{ $product->stock }}'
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

    <form method="POST" action="{{ route('sales.store') }}" class="form" id="saleForm">
      @csrf

      <div class="card" style="box-shadow:none; margin-bottom:16px;">
        <div class="card-header">
          <div>
            <h3 class="card-title">Thông tin khách hàng</h3>
            <p class="card-sub">Nhập số điện thoại để tra cứu điểm</p>
          </div>
        </div>

        <div class="card-body">
          <input
            type="text"
            class="input"
            id="customerPhone"
            placeholder="Nhập số điện thoại khách hàng"
            onblur="findCustomer()"
          >

          <input type="hidden" name="customer_id" id="customerId">

          <div id="customerInfo" style="margin-top:10px; color:#475569;">
            Khách lẻ / chưa tra cứu khách hàng
          </div>

          <div id="quickCustomerBox" style="display:none; margin-top:12px; padding:12px; border:1px solid rgba(15,23,42,.10); border-radius:14px;">
            <div style="font-weight:700; margin-bottom:8px;">Không tìm thấy khách. Tạo nhanh khách mới</div>
            <input class="input" id="quickCustomerName" placeholder="Tên khách hàng">
            <button type="button" class="btn btn-primary" style="margin-top:10px;" onclick="quickCreateCustomer()">Tạo khách nhanh</button>
          </div>

          <input
            class="input"
            style="margin-top:12px"
            type="number"
            name="points_used"
            id="pointsUsed"
            value="0"
            min="0"
            placeholder="Số điểm muốn dùng"
            oninput="updateTotals()"
          >

          <input class="input" name="notes" placeholder="Ghi chú" style="margin-top:12px">
        </div>
      </div>

      <div class="card" style="box-shadow:none;">
        <div class="card-header">
          <div>
            <h3 class="card-title">Sản phẩm trong hóa đơn</h3>
            <p class="card-sub">Danh sách sản phẩm bạn đã chọn</p>
          </div>
        </div>

        <div class="card-body">
          <div class="table-wrap">
            <table class="table">
              <thead>
                <tr>
                  <th>Tên sản phẩm</th>
                  <th style="width:140px">Đơn giá</th>
                  <th style="width:140px">Số lượng</th>
                  <th style="width:160px">Thành tiền</th>
                  <th style="width:120px">Hành động</th>
                </tr>
              </thead>
              <tbody id="saleItemsBody">
                <tr id="emptyRow">
                  <td colspan="5" style="text-align:center; padding:18px; color:#64748b;">
                    Chưa có sản phẩm nào trong hóa đơn.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div id="hiddenInputs"></div>

          <div style="margin-top:18px; display:grid; gap:8px; max-width:420px; margin-left:auto;">
            <div style="display:flex; justify-content:space-between;">
              <span>Tạm tính:</span>
              <strong id="subtotalText">0đ</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span>Giảm từ điểm:</span>
              <strong id="discountText">0đ</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span>Thành tiền:</span>
              <strong id="finalTotalText">0đ</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span>Điểm sẽ cộng:</span>
              <strong id="earnedPointsText">0</strong>
            </div>
          </div>
        </div>
      </div>

      <button class="btn btn-primary" type="submit">Lưu hóa đơn</button>
    </form>
  </div>
</div>

<script>
  const selectedProducts = {};
  let currentCustomerPoints = 0;

  function formatMoney(value) {
    return Number(value).toLocaleString('vi-VN');
  }

  function addProductRow(productId, name, price, stock) {
    const qtyInput = document.getElementById('qty-' + productId);
    const quantity = parseInt(qtyInput.value);

    if (!quantity || quantity <= 0) {
      alert('Số lượng phải lớn hơn 0.');
      return;
    }

    if (quantity > parseInt(stock)) {
      alert('Số lượng vượt quá tồn kho.');
      return;
    }

    if (selectedProducts[productId]) {
      alert('Sản phẩm này đã có trong hóa đơn.');
      return;
    }

    selectedProducts[productId] = {
      productId: productId,
      name: name,
      price: parseInt(price),
      quantity: quantity
    };

    renderSaleItems();
    qtyInput.value = 1;
  }

  function updateQuantity(productId, value) {
    const qty = parseInt(value);

    if (!qty || qty <= 0) {
      return;
    }

    if (selectedProducts[productId]) {
      selectedProducts[productId].quantity = qty;
      renderSaleItems();
    }
  }

  function removeRow(productId) {
    delete selectedProducts[productId];
    renderSaleItems();
  }

  function renderSaleItems() {
    const tbody = document.getElementById('saleItemsBody');
    const hiddenInputs = document.getElementById('hiddenInputs');

    tbody.innerHTML = '';
    hiddenInputs.innerHTML = '';

    const items = Object.values(selectedProducts);

    if (items.length === 0) {
      tbody.innerHTML = `
        <tr id="emptyRow">
          <td colspan="5" style="text-align:center; padding:18px; color:#64748b;">
            Chưa có sản phẩm nào trong hóa đơn.
          </td>
        </tr>
      `;
      updateTotals();
      return;
    }

    items.forEach((item, index) => {
      const subtotal = item.price * item.quantity;

      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${item.name}</td>
        <td>${formatMoney(item.price)}đ</td>
        <td>
          <input
            class="input"
            type="number"
            min="1"
            value="${item.quantity}"
            style="width:90px"
            oninput="updateQuantity('${item.productId}', this.value)"
          >
        </td>
        <td>${formatMoney(subtotal)}đ</td>
        <td>
          <button class="btn btn-danger btn-sm" type="button" onclick="removeRow('${item.productId}')">Xóa</button>
        </td>
      `;
      tbody.appendChild(row);

      hiddenInputs.insertAdjacentHTML('beforeend', `
        <div>
          <input type="hidden" name="products[${index}][product_id]" value="${item.productId}">
          <input type="hidden" name="products[${index}][quantity]" value="${item.quantity}">
        </div>
      `);
    });

    updateTotals();
  }

  function getSubtotal() {
    return Object.values(selectedProducts).reduce((sum, item) => {
      return sum + (item.price * item.quantity);
    }, 0);
  }

  function updateTotals() {
    const subtotal = getSubtotal();

    let pointsUsed = parseInt(document.getElementById('pointsUsed').value || 0);
    if (pointsUsed < 0) pointsUsed = 0;

    if (pointsUsed > currentCustomerPoints) {
      pointsUsed = currentCustomerPoints;
      document.getElementById('pointsUsed').value = pointsUsed;
    }

    let discount = pointsUsed * 1000;
    if (discount > subtotal) {
      discount = subtotal;
      pointsUsed = Math.floor(subtotal / 1000);
      document.getElementById('pointsUsed').value = pointsUsed;
    }

    const finalTotal = subtotal - discount;
    const earnedPoints = Math.floor(finalTotal / 10000);

    document.getElementById('subtotalText').innerText = formatMoney(subtotal) + 'đ';
    document.getElementById('discountText').innerText = formatMoney(discount) + 'đ';
    document.getElementById('finalTotalText').innerText = formatMoney(finalTotal) + 'đ';
    document.getElementById('earnedPointsText').innerText = earnedPoints;
  }

  function findCustomer() {
    const phone = document.getElementById('customerPhone').value.trim();

    if (phone === '') {
      document.getElementById('customerId').value = '';
      currentCustomerPoints = 0;
      document.getElementById('customerInfo').innerHTML = 'Khách lẻ / chưa tra cứu khách hàng';
      document.getElementById('quickCustomerBox').style.display = 'none';
      updateTotals();
      return;
    }

    fetch(`{{ route('customers.find') }}?phone=${encodeURIComponent(phone)}`)
      .then(res => res.json())
      .then(data => {
        if (!data.found) {
          document.getElementById('customerId').value = '';
          currentCustomerPoints = 0;
          document.getElementById('customerInfo').innerHTML = 'Không tìm thấy khách hàng';
          document.getElementById('quickCustomerBox').style.display = 'block';
          updateTotals();
          return;
        }

        const c = data.customer;
        document.getElementById('customerId').value = c.id;
        currentCustomerPoints = parseInt(c.points || 0);
        document.getElementById('quickCustomerBox').style.display = 'none';

        document.getElementById('customerInfo').innerHTML =
          `<b>${c.name}</b> • SĐT: ${c.phone} • Điểm hiện có: <b>${c.points}</b>`;

        updateTotals();
      });
  }

  function quickCreateCustomer() {
    const phone = document.getElementById('customerPhone').value.trim();
    const name = document.getElementById('quickCustomerName').value.trim();

    if (phone === '' || name === '') {
      alert('Vui lòng nhập số điện thoại và tên khách hàng.');
      return;
    }

    fetch(`{{ route('customers.quick-store') }}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': `{{ csrf_token() }}`
      },
      body: JSON.stringify({
        phone: phone,
        name: name
      })
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        alert('Không thể tạo khách hàng.');
        return;
      }

      const c = data.customer;
      document.getElementById('customerId').value = c.id;
      currentCustomerPoints = parseInt(c.points || 0);
      document.getElementById('quickCustomerBox').style.display = 'none';
      document.getElementById('customerInfo').innerHTML =
        `<b>${c.name}</b> • SĐT: ${c.phone} • Điểm hiện có: <b>${c.points}</b>`;
      updateTotals();
    });
  }

  document.getElementById('saleForm').addEventListener('submit', function(e) {
    const hidden = document.getElementById('hiddenInputs');

    if (hidden.children.length === 0) {
      e.preventDefault();
      alert('Vui lòng thêm ít nhất một sản phẩm vào hóa đơn.');
    }
  });
</script>
@endsection