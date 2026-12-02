(function (window) {
  'use strict';

  const KEYS = {
    PRODUCTS: 'novawear_demo_products_v1',
    CART: 'novawear_demo_cart_v1',
    ORDERS: 'novawear_demo_orders_v1',
    VOUCHER: 'novawear_demo_voucher_v1',
  };

  const DEFAULT_PRODUCTS = [
    {
      id: 101,
      name: 'Áo Khoác Bomber Tech Minimalist',
      category: 'Áo Khoác',
      price: 690000,
      oldPrice: 890000,
      badge: 'BÁN CHẠY',
      stock: 28,
      colors: ['Đen Obsidian', 'Xanh Navy', 'Xám Khói'],
      sizes: ['M', 'L', 'XL'],
      colorHex: '#1e293b',
      accentHex: '#38bdf8',
      shape: 'jacket',
      description: 'Chất liệu gió 2 lớp trượt nước, form boxy hiện đại, khóa kéo kim loại YKK bền bỉ.'
    },
    {
      id: 102,
      name: 'Áo Sơ Mi Oxford Linen Thoáng Mát',
      category: 'Áo Sơ Mi & Thun',
      price: 390000,
      oldPrice: 480000,
      badge: 'MỚI',
      stock: 42,
      colors: ['Trắng Kem', 'Xanh Pastel'],
      sizes: ['S', 'M', 'L', 'XL'],
      colorHex: '#0284c7',
      accentHex: '#bae6fd',
      shape: 'shirt',
      description: 'Vải sợi tự nhiên ít nhăn, thoáng khí cả ngày dài, phù hợp công sở và dạo phố.'
    },
    {
      id: 103,
      name: 'Áo Thun Heavyweight Cotton 260GSM',
      category: 'Áo Sơ Mi & Thun',
      price: 259000,
      oldPrice: 320000,
      badge: '-19%',
      stock: 65,
      colors: ['Đen', 'Trắng', 'Rêu Olive'],
      sizes: ['S', 'M', 'L', 'XL'],
      colorHex: '#0f766e',
      accentHex: '#99f6e4',
      shape: 'tee',
      description: 'Cotton 100% dày dặn đứng form, cổ bo dệt dày không bai dão sau nhiều lần giặt.'
    },
    {
      id: 104,
      name: 'Quần Tây Baggy Pleated Ly Kép',
      category: 'Quần & Chân Váy',
      price: 490000,
      oldPrice: 590000,
      badge: 'HOT',
      stock: 34,
      colors: ['Than Chì', 'Be Sand'],
      sizes: ['S', 'M', 'L', 'XL'],
      colorHex: '#334155',
      accentHex: '#cbd5e1',
      shape: 'pants',
      description: 'Thiết kế ly kép thanh lịch, co giãn nhẹ 4 chiều giúp di chuyển thoải mái.'
    },
    {
      id: 105,
      name: 'Áo Blazer Oversize Studio Line',
      category: 'Áo Khoác',
      price: 850000,
      oldPrice: 1050000,
      badge: 'CAO CẤP',
      stock: 16,
      colors: ['Nâu Mocha', 'Đen Tuyền'],
      sizes: ['S', 'M', 'L'],
      colorHex: '#7c2d12',
      accentHex: '#fdba74',
      shape: 'jacket',
      description: 'Đệm vai vừa vặn, lớp lót lụa thoáng nhẹ, dễ phối cùng áo thun hoặc sơ mi.'
    },
    {
      id: 106,
      name: 'Quần Jeans Ống Suông Selvedge',
      category: 'Quần & Chân Váy',
      price: 540000,
      oldPrice: 650000,
      badge: '',
      stock: 22,
      colors: ['Xanh Indigo', 'Xám Wash'],
      sizes: ['29', '30', '31', '32'],
      colorHex: '#1d4ed8',
      accentHex: '#93c5fd',
      shape: 'pants',
      description: 'Denim 13oz wash mềm công nghệ mới, giữ màu lâu và tôn dáng chân.'
    },
    {
      id: 107,
      name: 'Túi Tote Canvas Chống Thấm 16 Inch',
      category: 'Phụ Kiện',
      price: 320000,
      oldPrice: 390000,
      badge: 'TIỆN ÍCH',
      stock: 50,
      colors: ['Đen', 'Kem Tự Nhiên'],
      sizes: ['Freesize'],
      colorHex: '#4338ca',
      accentHex: '#c7d2fe',
      shape: 'bag',
      description: 'Ngăn chống sốc laptop 16 inch, khóa kéo miệng túi an toàn, quai đeo êm vai.'
    },
    {
      id: 108,
      name: 'Mũ Lưỡi Trai Corduroy Logo Thêu Nổi',
      category: 'Phụ Kiện',
      price: 195000,
      oldPrice: 240000,
      badge: '',
      stock: 48,
      colors: ['Xanh Rêu', 'Nâu Đất', 'Đen'],
      sizes: ['Freesize'],
      colorHex: '#047857',
      accentHex: '#a7f3d0',
      shape: 'cap',
      description: 'Chất nhung tăm mềm mịn, khóa điều chỉnh kim loại phía sau vừa vặn mọi cỡ đầu.'
    }
  ];

  const DEFAULT_ORDERS = [
    {
      code: 'NW-2401',
      customerName: 'Nguyễn Minh Khoa',
      phone: '0908112233',
      address: 'Quận 3, TP. Hồ Chí Minh',
      paymentMethod: 'COD (Thanh toán khi nhận hàng)',
      voucher: 'NOVA10',
      discount: 94900,
      total: 854100,
      status: 'done',
      createdAt: '2026-12-01 14:20',
      items: [
        { name: 'Áo Khoác Bomber Tech Minimalist', size: 'L', color: 'Đen Obsidian', qty: 1, price: 690000 },
        { name: 'Áo Thun Heavyweight Cotton 260GSM', size: 'L', color: 'Trắng', qty: 1, price: 259000 }
      ]
    },
    {
      code: 'NW-2402',
      customerName: 'Trần Thảo Vy',
      phone: '0919556677',
      address: 'Cầu Giấy, Hà Nội',
      paymentMethod: 'Chuyển khoản VietQR',
      voucher: '',
      discount: 0,
      total: 810000,
      status: 'shipping',
      createdAt: '2026-12-02 09:45',
      items: [
        { name: 'Quần Tây Baggy Pleated Ly Kép', size: 'M', color: 'Be Sand', qty: 1, price: 490000 },
        { name: 'Túi Tote Canvas Chống Thấm 16 Inch', size: 'Freesize', color: 'Kem Tự Nhiên', qty: 1, price: 320000 }
      ]
    },
    {
      code: 'NW-2403',
      customerName: 'Lê Hoàng Nam',
      phone: '0977889900',
      address: 'Hải Châu, Đà Nẵng',
      paymentMethod: 'COD (Thanh toán khi nhận hàng)',
      voucher: '',
      discount: 0,
      total: 850000,
      status: 'pending',
      createdAt: '2026-12-02 18:10',
      items: [
        { name: 'Áo Blazer Oversize Studio Line', size: 'L', color: 'Đen Tuyền', qty: 1, price: 850000 }
      ]
    }
  ];

  function clone(val) {
    return JSON.parse(JSON.stringify(val));
  }

  function readJson(key, fallback) {
    try {
      const raw = window.localStorage.getItem(key);
      if (!raw) return clone(fallback);
      return JSON.parse(raw);
    } catch (e) {
      return clone(fallback);
    }
  }

  function writeJson(key, data) {
    try {
      window.localStorage.setItem(key, JSON.stringify(data));
    } catch (e) {
      // Ignore storage quota errors in restricted iframe contexts
    }
  }

  function ensureInit() {
    if (!window.localStorage.getItem(KEYS.PRODUCTS)) {
      writeJson(KEYS.PRODUCTS, DEFAULT_PRODUCTS);
    }
    if (!window.localStorage.getItem(KEYS.ORDERS)) {
      writeJson(KEYS.ORDERS, DEFAULT_ORDERS);
    }
  }

  function formatVnd(amount) {
    return new Intl.NumberFormat('vi-VN').format(Number(amount || 0)) + '₫';
  }

  function renderProductSvg(product) {
    const bg = product.colorHex || '#1e293b';
    const accent = product.accentHex || '#60a5fa';
    const shape = product.shape || 'shirt';

    let garmentPath = '';
    if (shape === 'jacket') {
      garmentPath = '<path d="M135 65 L175 52 L200 72 L225 52 L265 65 L292 128 L264 142 L250 105 L250 225 L150 225 L150 105 L136 142 L108 128 Z" fill="' + bg + '" stroke="' + accent + '" stroke-width="4"/><line x1="200" y1="72" x2="200" y2="225" stroke="' + accent + '" stroke-width="3"/>';
    } else if (shape === 'pants') {
      garmentPath = '<path d="M155 55 L245 55 L262 232 L218 232 L200 128 L182 232 L138 232 Z" fill="' + bg + '" stroke="' + accent + '" stroke-width="4"/><line x1="155" y1="76" x2="245" y2="76" stroke="' + accent + '" stroke-width="3"/>';
    } else if (shape === 'bag') {
      garmentPath = '<path d="M170 92 C170 58, 230 58, 230 92" fill="none" stroke="' + accent + '" stroke-width="7"/><rect x="135" y="92" width="130" height="135" rx="14" fill="' + bg + '" stroke="' + accent + '" stroke-width="4"/><rect x="165" y="135" width="70" height="45" rx="8" fill="rgba(255,255,255,0.14)"/>';
    } else if (shape === 'cap') {
      garmentPath = '<path d="M130 165 C130 95, 250 95, 255 165 Z" fill="' + bg + '" stroke="' + accent + '" stroke-width="4"/><path d="M125 165 Q215 152 295 178 Q210 192 125 165 Z" fill="' + accent + '"/>';
    } else {
      garmentPath = '<path d="M135 66 L172 52 Q200 72 228 52 L265 66 L290 120 L258 134 L245 104 L245 225 L155 225 L155 104 L142 134 L110 120 Z" fill="' + bg + '" stroke="' + accent + '" stroke-width="4"/>';
    }

    return '<svg viewBox="0 0 400 280" xmlns="http://www.w3.org/2000/svg">'
      + '<defs><linearGradient id="g' + product.id + '" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#f8fafc"/><stop offset="100%" stop-color="#e2e8f0"/></linearGradient></defs>'
      + '<rect width="400" height="280" fill="url(#g' + product.id + ')"/>'
      + '<circle cx="330" cy="52" r="46" fill="' + accent + '" fill-opacity="0.22"/>'
      + '<circle cx="68" cy="225" r="56" fill="' + bg + '" fill-opacity="0.08"/>'
      + garmentPath
      + '<text x="200" y="262" text-anchor="middle" font-family="system-ui,sans-serif" font-size="12" font-weight="700" fill="#64748b">NOVAWEAR STUDIO</text>'
      + '</svg>';
  }

  ensureInit();

  window.NovaStore = {
    formatVnd: formatVnd,
    renderProductSvg: renderProductSvg,

    getProducts: function () {
      return readJson(KEYS.PRODUCTS, DEFAULT_PRODUCTS);
    },
    saveProducts: function (list) {
      writeJson(KEYS.PRODUCTS, list);
    },
    addProduct: function (item) {
      const list = this.getProducts();
      const maxId = list.reduce(function (m, p) { return Math.max(m, Number(p.id || 0)); }, 100);
      item.id = maxId + 1;
      list.unshift(item);
      this.saveProducts(list);
      return item;
    },
    updateProduct: function (id, patch) {
      const list = this.getProducts().map(function (p) {
        return Number(p.id) === Number(id) ? Object.assign({}, p, patch) : p;
      });
      this.saveProducts(list);
    },
    deleteProduct: function (id) {
      const list = this.getProducts().filter(function (p) { return Number(p.id) !== Number(id); });
      this.saveProducts(list);
    },

    getCart: function () {
      return readJson(KEYS.CART, []);
    },
    saveCart: function (cart) {
      writeJson(KEYS.CART, cart);
    },
    addToCart: function (product, size, color, qty) {
      const cart = this.getCart();
      const s = size || (product.sizes && product.sizes[0]) || 'M';
      const c = color || (product.colors && product.colors[0]) || 'Mặc định';
      const q = Math.max(1, Number(qty || 1));
      const existing = cart.find(function (i) {
        return Number(i.productId) === Number(product.id) && i.size === s && i.color === c;
      });
      if (existing) {
        existing.qty += q;
      } else {
        cart.push({
          productId: product.id,
          name: product.name,
          price: Number(product.price),
          size: s,
          color: c,
          qty: q,
          shape: product.shape,
          colorHex: product.colorHex,
          accentHex: product.accentHex
        });
      }
      this.saveCart(cart);
      return cart;
    },
    updateCartQty: function (index, delta) {
      const cart = this.getCart();
      if (!cart[index]) return cart;
      cart[index].qty += delta;
      if (cart[index].qty <= 0) {
        cart.splice(index, 1);
      }
      this.saveCart(cart);
      return cart;
    },
    clearCart: function () {
      writeJson(KEYS.CART, []);
      writeJson(KEYS.VOUCHER, '');
    },

    getVoucher: function () {
      return readJson(KEYS.VOUCHER, '');
    },
    setVoucher: function (code) {
      writeJson(KEYS.VOUCHER, String(code || '').trim().toUpperCase());
    },

    getOrders: function () {
      return readJson(KEYS.ORDERS, DEFAULT_ORDERS);
    },
    createOrder: function (customer) {
      const cart = this.getCart();
      if (!cart.length) return null;
      const subtotal = cart.reduce(function (sum, i) { return sum + (i.price * i.qty); }, 0);
      const voucher = this.getVoucher();
      const discount = voucher === 'NOVA10' ? Math.round(subtotal * 0.1) : 0;
      const total = Math.max(0, subtotal - discount);
      const orders = this.getOrders();
      const code = 'NW-' + String(2400 + orders.length + 1);
      const now = new Date();
      const stamp = now.toISOString().slice(0, 16).replace('T', ' ');

      const newOrder = {
        code: code,
        customerName: customer.name,
        phone: customer.phone,
        address: customer.address,
        paymentMethod: customer.paymentMethod,
        voucher: voucher,
        discount: discount,
        total: total,
        status: 'pending',
        createdAt: stamp,
        items: cart.map(function (i) {
          return { name: i.name, size: i.size, color: i.color, qty: i.qty, price: i.price };
        })
      };
      orders.unshift(newOrder);
      writeJson(KEYS.ORDERS, orders);
      this.clearCart();
      return newOrder;
    },
    updateOrderStatus: function (code, status) {
      const orders = this.getOrders().map(function (o) {
        return o.code === code ? Object.assign({}, o, { status: status }) : o;
      });
      writeJson(KEYS.ORDERS, orders);
    },

    resetDemo: function () {
      writeJson(KEYS.PRODUCTS, DEFAULT_PRODUCTS);
      writeJson(KEYS.ORDERS, DEFAULT_ORDERS);
      this.clearCart();
    }
  };
})(window);
