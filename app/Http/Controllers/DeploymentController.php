<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\Deployment;
use App\Services\DeploymentService;
use Illuminate\Http\Request;

class DeploymentController extends Controller
{
    public function index()
    {
        $websites = Website::all();
        return view('deployments.index', compact('websites'));
    }

    public function create()
    {
        return view('deployments.create');
    }

    public function store(Request $request, DeploymentService $deploymentService)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'path' => 'required|string',
            'deployment_type' => 'required|in:git,upload',
            'repository_url' => 'required_if:deployment_type,git|nullable|url',
            'branch' => 'nullable|string|max:255',
        ]);

        $website = Website::create([
            'name' => $request->name,
            'domain' => $request->domain,
            'path' => $request->path,
            'deployment_type' => $request->deployment_type,
            'repository_url' => $request->repository_url,
            'branch' => $request->branch ?? 'main',
        ]);

        return redirect()->route('deployments.index')->with('success', 'Website created successfully');
    }

    public function deploy(Website $website, DeploymentService $deploymentService)
    {
        $deployment = Deployment::create([
            'website_id' => $website->id,
            'status' => 'running',
            'type' => $website->deployment_type,
        ]);

        try {
            if ($website->deployment_type === 'git') {
                $result = $deploymentService->deployFromGit(
                    $website->path,
                    $website->repository_url,
                    $website->branch
                );
            } else {
                // Handle upload deployment
                $result = ['success' => false, 'output' => 'Upload deployment not implemented'];
            }

            $deployment->update([
                'status' => $result['success'] ? 'success' : 'failed',
                'logs' => $result['output'],
                'commit_hash' => $result['commit_hash'] ?? null,
            ]);

            return redirect()->route('deployments.index')->with('success', 'Deployment completed');
        } catch (\Exception $e) {
            $deployment->update([
                'status' => 'failed',
                'logs' => $e->getMessage(),
            ]);

            return redirect()->route('deployments.index')->with('error', 'Deployment failed: ' . $e->getMessage());
        }
    }

    public function destroy(Website $website)
    {
        $website->delete();
        return redirect()->route('deployments.index')->with('success', 'Website deleted successfully');
    }
}
