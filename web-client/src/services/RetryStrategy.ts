export class RetryStrategy {
  async retry<T>(fn: () => Promise<T>, retries = 3, delay = 500): Promise<T> {
    try {
      return await fn();
    } catch (err: any) {
      // Special case: backend rate limit 429
      if (err.isRateLimit) {
        const waitMs = err.retryAfterMs || (err.retryAfter * 1000);
        console.warn(`Rate limit hit — waiting ${err.retryAfter || waitMs / 1000}s`);
        await new Promise((res) => setTimeout(res, waitMs));
        // Retry the same operation after waiting
        return this.retry(fn, retries, delay);
      }

      if (retries <= 0) throw err;

      await new Promise((r) => setTimeout(r, delay));
      return this.retry(fn, retries - 1, delay * 2);
    }
  }
}
