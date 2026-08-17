import { TestBed } from '@angular/core/testing';
import { BrandingService, TenantBranding } from './branding.service';

describe('BrandingService', () => {
  it('applies tenant branding to reactive state and CSS variables', () => {
    const service = TestBed.inject(BrandingService);
    const branding: TenantBranding = {
      companyName: 'Tenant Demo',
      primary: '#112233',
      secondary: '#445566',
      accent: '#778899',
    };

    service.apply(branding);

    expect(service.branding()).toEqual(branding);
    expect(document.documentElement.style.getPropertyValue('--tenant-primary')).toBe('#112233');
  });
});
