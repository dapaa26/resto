import { computed, reactive, watch } from 'vue';
import type { MenuItem } from '@/data/menu';

export type CartLine = {
  item: MenuItem;
  qty: number;
};

type CartState = {
  lines: CartLine[];
};

const CART_KEY = 'mr_cart_v1';

function loadCart(): CartState {
  try {
    const raw = localStorage.getItem(CART_KEY);
    if (!raw) return { lines: [] };
    const parsed = JSON.parse(raw) as CartState;
    if (!parsed?.lines?.length) return { lines: [] };
    return parsed;
  } catch {
    return { lines: [] };
  }
}

const state = reactive<CartState>(loadCart());

watch(
  () => state.lines,
  (lines) => {
    localStorage.setItem(CART_KEY, JSON.stringify({ lines }));
  },
  { deep: true }
);

export function useCart() {
  const count = computed(() => state.lines.reduce((acc, l) => acc + l.qty, 0));
  const subtotal = computed(() => state.lines.reduce((acc, l) => acc + l.qty * l.item.price, 0));

  function add(item: MenuItem, qty = 1) {
    const safeQty = Math.max(1, Math.floor(qty));
    const existing = state.lines.find((l) => l.item.id === item.id);
    if (existing) {
      existing.qty += safeQty;
      return;
    }
    state.lines.push({ item, qty: safeQty });
  }

  function setQty(itemId: string, qty: number) {
    const line = state.lines.find((l) => l.item.id === itemId);
    if (!line) return;
    const next = Math.max(1, Math.floor(qty));
    line.qty = next;
  }

  function inc(itemId: string) {
    const line = state.lines.find((l) => l.item.id === itemId);
    if (!line) return;
    line.qty += 1;
  }

  function dec(itemId: string) {
    const line = state.lines.find((l) => l.item.id === itemId);
    if (!line) return;
    line.qty = Math.max(1, line.qty - 1);
  }

  function remove(itemId: string) {
    const idx = state.lines.findIndex((l) => l.item.id === itemId);
    if (idx >= 0) state.lines.splice(idx, 1);
  }

  function clear() {
    state.lines.splice(0, state.lines.length);
  }

  return {
    state,
    count,
    subtotal,
    add,
    setQty,
    inc,
    dec,
    remove,
    clear
  };
}

