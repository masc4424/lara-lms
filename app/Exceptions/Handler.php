<?php

namespace App\Exceptions;

Use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Throwable $exception)
    {
      // Only apply to API routes or requests expecting JSON
      if ($request->is('api/*') || $request->expectsJson()) 
      {
        if ($exception instanceof MethodNotAllowedHttpException) {
            return response()->json([
                'status' => (string)405,
                'message' => 'HTTP method not allowed.'
            ], 200);
        }

        if ($exception instanceof NotFoundHttpException || $exception instanceof ModelNotFoundException) {
            return response()->json([
                'status' => (string)404,
                'message' => 'Resource not found.'
            ], 200);
        }

        if ($exception instanceof ValidationException) {
            return response()->json([
                'status' => (string)422,
                'message' => 'Validation failed.',
                'errors' => $exception->errors()
            ], 200);
        }

        if ($exception instanceof AuthenticationException) {
          return response()->json([
              'status' => (string)401,
              'message' => $exception->getMessage(),
              'data'    => (object)[],
          ], 200);
        }

        // // Default catch-all
        // return response()->json([
        //     'status' => (string)500,
        //     'message' => 'Something went wrong.',
        //     'error' => $exception->getMessage()
        // ], 200);
      }
      return parent::render($request, $exception);
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            $response_segment = last($request->segments());
            $response_type = 'obj';
            if($response_segment == 'get-event' || $response_segment == 'get-agenda')
            {
                $response_type = 'arr';
            }
            return response()->json([
                'status' => (string)401,
                'message' => $exception->getMessage(),
                'data'    => $response_type=='obj' ? (object)[] : [],
            ], 200);
        }
        return redirect()->guest($exception->redirectTo() ?? route('login'));
    }
}
