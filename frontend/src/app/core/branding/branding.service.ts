import { DOCUMENT } from '@angular/common';
import { inject, Injectable, signal } from '@angular/core';

export interface TenantBranding {
  readonly companyName: string;
  readonly primary: string;
  readonly secondary: string;
  readonly accent: string;
}

const DEFAULT_BRANDING: TenantBranding = {
  companyName: 'Xpert CRM',
  primary: '#2563eb',
  secondary: '#0f172a',
  accent: '#14b8a6',
};

@Injectable({ providedIn: 'root' })
export class BrandingService {
  private readonly document = inject(DOCUMENT);
  readonly branding = signal<TenantBranding>(DEFAULT_BRANDING);

  apply(branding: TenantBranding): void {
    this.branding.set(branding);
    const styles = this.document.documentElement.style;
    styles.setProperty('--tenant-primary', branding.primary);
    styles.setProperty('--tenant-secondary', branding.secondary);
    styles.setProperty('--tenant-accent', branding.accent);
  }
}

