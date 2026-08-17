import { Injectable, signal } from '@angular/core';
import { Passkeys, type RegistrationResponse, type VerifyResponse } from '@laravel/passkeys';

const AUTH_PREFIX = '/api/v1/auth';

@Injectable({ providedIn: 'root' })
export class PasskeyService {
  readonly supported = signal(Passkeys.isSupported());
  readonly busy = signal(false);

  async register(name: string): Promise<RegistrationResponse> {
    this.configure();
    this.busy.set(true);
    try {
      return await Passkeys.register({
        name,
        routes: {
          options: `${AUTH_PREFIX}/user/passkeys/options`,
          submit: `${AUTH_PREFIX}/user/passkeys`,
        },
      });
    } finally {
      this.busy.set(false);
    }
  }

  async login(remember = false): Promise<VerifyResponse> {
    this.configure();
    this.busy.set(true);
    try {
      return await Passkeys.verify({
        remember,
        routes: {
          options: `${AUTH_PREFIX}/passkeys/login/options`,
          submit: `${AUTH_PREFIX}/passkeys/login`,
        },
      });
    } finally {
      this.busy.set(false);
    }
  }

  cancel(): void {
    Passkeys.cancel();
    this.busy.set(false);
  }

  private configure(): void {
    Passkeys.configure({
      fetch: {
        credentials: 'include',
        headers: {
          Accept: 'application/json',
          'X-XSRF-TOKEN': this.readXsrfToken(),
        },
      },
    });
  }

  private readXsrfToken(): string {
    const cookie = document.cookie
      .split('; ')
      .find((value) => value.startsWith('XSRF-TOKEN='));

    return cookie ? decodeURIComponent(cookie.substring('XSRF-TOKEN='.length)) : '';
  }
}

