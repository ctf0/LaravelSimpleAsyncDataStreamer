# LaravelSimpleAsyncDataStreamer

a simple async message/data streamer, that you can include it anywhere in your app and stream the data as soon as its recived from another end while being 100% decoupled.

its kinda similar to [context](https://laravel.com/docs/master/context#main-content) but much simpler and without the auto logging of data, you can use it to easily group all your process messages into one place instead of using a scatterd loggers everywhere or passing dependencies to deeply nested logic.

usage examples :

- a console command with nested steps
- a multi step pipeline
- etc...

## Usage

- first bind the class to the ioc in `AppServiceProvider`

```php
use App\SimpleDataStreamer;

public function register(): void
{
    $this->app->scoped(SimpleDataStreamer::class, static fn (): SimpleDataStreamer => new SimpleDataStreamer());
}
```

- listen to emitted messages and stream them
    - the stream is async which means it doesnt block whatever comes after it.

```php
SimpleDataStreamer::stream(function (string $msg, array $data): void {
    // do whatever you want
});
```

- next anywhere you want to emit a message

```php
SimpleDataStreamer::step('data process');
// or
SimpleDataStreamer::append('processing done', [
    'some' => 'data'
]);
```