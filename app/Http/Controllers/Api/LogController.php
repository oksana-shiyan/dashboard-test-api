<?php

namespace App\Http\Controllers\Api;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Crypt;
use Rap2hpoutre\LaravelLogViewer\LaravelLogViewer;

class LogController extends BaseController
{

    /**
     * @var LaravelLogViewer
     */
    private $logViewer;

    /**
     * LogViewerController constructor.
     */
    public function __construct()
    {
        $this->logViewer = new LaravelLogViewer();
    }

    /**
     * @return JsonResponse
     */
    public function index()
    {
        $files = $this->logViewer->getFiles(true);

        foreach ($files as $key => $value) {
            $files[$key] = [
                'name' => $value,
                'key' => Crypt::encrypt($value)
            ];
        }


        $data = [
            'files' => $files
        ];

        return response()->json(new JsonResource($data), Response::HTTP_OK);
    }

    /**
     * @param string $key
     * @return mixed
     * @throws Exception
     */
    public function download($key)
    {
        $this->logViewer->pathToLogFile(Crypt::decrypt($key));

        return response()->download($this->logViewer->pathToLogFile(Crypt::decrypt($key)));
    }

    /**
     * @param string $key
     * @return JsonResponse
     * @throws Exception
     */
    public function clear($key)
    {
        app('files')->put($this->logViewer->pathToLogFile(Crypt::decrypt($key)), '');

        return response()->json(new JsonResource([]), Response::HTTP_OK);
    }

//    public function failedJobsIndex(Request $request)
//    {
//        $page = $request->get('page', 1);
//        $perPage = $request->get('perPage', 5);
//        $offset = ($page-1) * $perPage;
//        $jobs = DB::table('failed_jobs')
//            ->offset($offset)
//            ->limit($perPage)
//            ->orderBy('failed_at', 'desc')
//            ->get();
//
//        $total = DB::table('failed_jobs')->count('id');
//        $jobs = new LengthAwarePaginator($jobs->toArray(), $total, $perPage, $page);
//        $jobs->setPath(route('dashboard.failed-jobs', ['lang' => $this->lang()]));
//
//        return response()->json(new ResourceCollection($jobs), Response::HTTP_OK);
//    }
//
//    public function failedJobsShow(int $id)
//    {
//        $job = DB::table('failed_jobs')->find($id);
//        return response()->json(new JsonResource($job), Response::HTTP_OK);
//    }
}
