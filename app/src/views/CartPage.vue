<template>
  <ion-page>
    <ion-header :translucent="true">
      <ion-toolbar>
        <ion-title>Cart</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content :fullscreen="true">
      <div v-if="cart.state.lines.length === 0" class="empty ion-padding">
        <ion-text color="medium">
          <h2 class="empty-title">Keranjang masih kosong</h2>
          <p>Pilih menu favoritmu dan tambahkan ke keranjang.</p>
        </ion-text>
        <ion-button router-link="/tabs/menu" expand="block">Lihat Menu</ion-button>
      </div>

      <div v-else>
        <ion-list inset>
          <ion-item v-for="line in cart.state.lines" :key="line.item.id">
            <ion-thumbnail slot="start">
              <ion-img :src="line.item.imageUrl" :alt="line.item.name" />
            </ion-thumbnail>
            <ion-label>
              <h2 class="title">{{ line.item.name }}</h2>
              <p class="price">{{ formatIDR(line.item.price) }}</p>
              <div class="qty-row">
                <ion-buttons>
                  <ion-button fill="outline" size="small" @click="cart.dec(line.item.id)">
                    <ion-icon slot="icon-only" :icon="removeOutline" />
                  </ion-button>
                  <ion-button fill="clear" size="small" class="qty">{{ line.qty }}</ion-button>
                  <ion-button fill="outline" size="small" @click="cart.inc(line.item.id)">
                    <ion-icon slot="icon-only" :icon="addOutline" />
                  </ion-button>
                </ion-buttons>
              </div>
            </ion-label>
            <ion-button
              slot="end"
              color="danger"
              fill="clear"
              @click="cart.remove(line.item.id)"
            >
              <ion-icon slot="icon-only" :icon="trashOutline" />
            </ion-button>
          </ion-item>
        </ion-list>
      </div>

      <ion-alert
        :is-open="checkoutOpen"
        header="Checkout"
        message="Pesanan kamu berhasil dibuat (demo). Terima kasih!"
        :buttons="[{ text: 'OK', role: 'confirm' }]"
        @didDismiss="onCheckoutDismiss"
      />
    </ion-content>

    <ion-footer v-if="cart.state.lines.length > 0">
      <ion-toolbar>
        <div class="footer-row">
          <div>
            <ion-text color="medium">
              <p class="total-label">Total</p>
            </ion-text>
            <ion-text color="primary" class="total-value">{{ formatIDR(cart.subtotal.value) }}</ion-text>
          </div>
          <ion-button @click="checkout" :disabled="cart.state.lines.length === 0">Checkout</ion-button>
        </div>
      </ion-toolbar>
    </ion-footer>
  </ion-page>
</template>

<script setup lang="ts">
import {
  IonAlert,
  IonButton,
  IonButtons,
  IonContent,
  IonFooter,
  IonHeader,
  IonIcon,
  IonImg,
  IonItem,
  IonLabel,
  IonList,
  IonPage,
  IonText,
  IonThumbnail,
  IonTitle,
  IonToolbar
} from '@ionic/vue';
import { ref } from 'vue';
import { addOutline, removeOutline, trashOutline } from 'ionicons/icons';
import { useCart } from '@/stores/cart';
import { formatIDR } from '@/utils/currency';

const cart = useCart();
const checkoutOpen = ref(false);

function checkout() {
  checkoutOpen.value = true;
}

function onCheckoutDismiss() {
  checkoutOpen.value = false;
  cart.clear();
}
</script>

<style scoped>
.empty {
  max-width: 560px;
  margin: 0 auto;
}

.empty-title {
  margin: 4px 0 6px 0;
  font-weight: 900;
}

.title {
  font-weight: 900;
}

.price {
  margin-top: 6px;
  font-weight: 800;
  color: var(--ion-color-primary);
}

.qty-row {
  margin-top: 8px;
}

.qty {
  min-width: 44px;
  font-weight: 900;
}

.footer-row {
  padding: 10px 12px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.total-label {
  margin: 0;
  font-size: 12px;
}

.total-value {
  font-weight: 900;
  font-size: 18px;
}
</style>

