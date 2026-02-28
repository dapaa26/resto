<template>
  <ion-page>
    <ion-header :translucent="true">
      <ion-toolbar>
        <ion-title>Profile</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content :fullscreen="true">
      <div class="ion-padding wrap">
        <ion-card class="card">
          <ion-card-header>
            <ion-card-title>Akun</ion-card-title>
          </ion-card-header>
          <ion-card-content>
            <ion-item lines="full">
              <ion-label>
                <p class="label">Email</p>
                <h2 class="value">{{ auth.user.value?.email || '-' }}</h2>
              </ion-label>
            </ion-item>

            <ion-button expand="block" color="danger" class="ion-margin-top" @click="logout">
              Logout
            </ion-button>
          </ion-card-content>
        </ion-card>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import {
  IonButton,
  IonCard,
  IonCardContent,
  IonCardHeader,
  IonCardTitle,
  IonContent,
  IonHeader,
  IonItem,
  IonLabel,
  IonPage,
  IonTitle,
  IonToolbar
} from '@ionic/vue';
import { useRouter } from 'vue-router';
import { useAuth } from '@/stores/auth';

const router = useRouter();
const auth = useAuth();

function logout() {
  auth.logout();
  router.replace('/login');
}
</script>

<style scoped>
.wrap {
  max-width: 560px;
  margin: 0 auto;
}

.card {
  border-radius: 18px;
}

.label {
  margin: 0;
  color: var(--ion-color-medium);
}

.value {
  margin: 6px 0 0 0;
  font-weight: 900;
}
</style>

