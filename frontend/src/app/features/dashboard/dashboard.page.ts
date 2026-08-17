import { ChangeDetectionStrategy, Component, inject } from '@angular/core';
import {
  IonBadge,
  IonButton,
  IonCard,
  IonCardContent,
  IonContent,
  IonHeader,
  IonIcon,
  IonTitle,
  IonToolbar,
} from '@ionic/angular/standalone';
import { addIcons } from 'ionicons';
import { cartOutline, cubeOutline, peopleOutline, sparklesOutline } from 'ionicons/icons';
import { BrandingService } from '../../core/branding/branding.service';

@Component({
  selector: 'app-dashboard',
  changeDetection: ChangeDetectionStrategy.OnPush,
  imports: [
    IonBadge,
    IonButton,
    IonCard,
    IonCardContent,
    IonContent,
    IonHeader,
    IonIcon,
    IonTitle,
    IonToolbar,
  ],
  templateUrl: './dashboard.page.html',
  styleUrl: './dashboard.page.scss',
})
export class DashboardPage {
  protected readonly branding = inject(BrandingService).branding;
  protected readonly modules = [
    { name: 'CRM', detail: 'Prospectos, clientes y oportunidades', icon: 'people-outline' },
    { name: 'Punto de venta', detail: 'Caja y ventas omnicanal', icon: 'cart-outline' },
    { name: 'Inventario', detail: 'Existencias y movimientos', icon: 'cube-outline' },
    { name: 'Agente virtual', detail: 'Conversaciones asistidas por Gemini', icon: 'sparkles-outline' },
  ];

  constructor() {
    addIcons({ cartOutline, cubeOutline, peopleOutline, sparklesOutline });
  }
}

