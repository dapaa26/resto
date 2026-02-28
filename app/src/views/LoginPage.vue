<template>
  <ion-page>
    <ion-content :fullscreen="true" class="ion-padding">
      <div class="login-wrap">
        <div class="brand">
          <ion-text color="primary">
            <h1>Mobile Resto</h1>
          </ion-text>
          <ion-text color="medium">
            <p>Login untuk mulai pesan makanan favoritmu.</p>
          </ion-text>
        </div>

        <ion-card class="login-card">
          <ion-card-content>
            <ion-item lines="full">
              <ion-input
                v-model="email"
                label="Email"
                label-placement="stacked"
                type="email"
                placeholder="nama@email.com"
                autocomplete="email"
                inputmode="email"
              />
            </ion-item>

            <ion-item lines="none">
              <ion-input
                v-model="password"
                label="Password"
                label-placement="stacked"
                type="password"
                placeholder="••••••••"
                autocomplete="current-password"
              />
            </ion-item>

            <ion-button expand="block" class="ion-margin-top" @click="onLogin">
              Login
            </ion-button>
          </ion-card-content>
        </ion-card>
      </div>

      <ion-toast
        :is-open="toastOpen"
        :message="toastMessage"
        duration="1800"
        @didDismiss="toastOpen = false"
      />
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import {
  IonButton,
  IonCard,
  IonCardContent,
  IonContent,
  IonInput,
  IonItem,
  IonPage,
  IonText,
  IonToast
} from '@ionic/vue';
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuth } from '@/stores/auth';

const router = useRouter();
const route = useRoute();
const auth = useAuth();

const email = ref('demo@mobileresto.id');
const password = ref('demo');

const toastOpen = ref(false);
const toastMessage = ref('');

function openToast(message: string) {
  toastMessage.value = message;
  toastOpen.value = true;
}

function onLogin() {
  try {
    auth.login(email.value, password.value);
    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : '/tabs/home';
    router.replace(redirect);
  } catch (e) {
    openToast(e instanceof Error ? e.message : 'Login gagal. Coba lagi.');
  }
}
</script>

<style scoped>
.login-wrap {
  min-height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 16px;
  max-width: 420px;
  margin: 0 auto;
}

.brand h1 {
  margin: 0;
  font-size: 28px;
  font-weight: 800;
  letter-spacing: -0.02em;
}

.brand p {
  margin: 6px 0 0 0;
}

.login-card {
  border-radius: 18px;
}
</style>

