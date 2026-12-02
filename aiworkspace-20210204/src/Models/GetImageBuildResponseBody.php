<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AIWorkSpace\V20210204\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageBuildResponseBody\buildConfig;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageBuildResponseBody\image;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageBuildResponseBody\resource;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageBuildResponseBody\targetRegistry;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageBuildResponseBody\userVpc;

class GetImageBuildResponseBody extends Model
{
    /**
     * @var string
     */
    public $accessibility;

    /**
     * @var buildConfig
     */
    public $buildConfig;

    /**
     * @var string
     */
    public $creator;

    /**
     * @var string
     */
    public $gmtCreateTime;

    /**
     * @var string
     */
    public $gmtModifiedTime;

    /**
     * @var image
     */
    public $image;

    /**
     * @var string
     */
    public $imageBuildId;

    /**
     * @var string
     */
    public $imageBuildJobId;

    /**
     * @var string
     */
    public $imageBuildJobName;

    /**
     * @var mixed[]
     */
    public $imageBuildJobTags;

    /**
     * @var string
     */
    public $imageId;

    /**
     * @var bool
     */
    public $overwriteImageTag;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var resource
     */
    public $resource;

    /**
     * @var targetRegistry
     */
    public $targetRegistry;

    /**
     * @var userVpc
     */
    public $userVpc;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'accessibility' => 'Accessibility',
        'buildConfig' => 'BuildConfig',
        'creator' => 'Creator',
        'gmtCreateTime' => 'GmtCreateTime',
        'gmtModifiedTime' => 'GmtModifiedTime',
        'image' => 'Image',
        'imageBuildId' => 'ImageBuildId',
        'imageBuildJobId' => 'ImageBuildJobId',
        'imageBuildJobName' => 'ImageBuildJobName',
        'imageBuildJobTags' => 'ImageBuildJobTags',
        'imageId' => 'ImageId',
        'overwriteImageTag' => 'OverwriteImageTag',
        'requestId' => 'RequestId',
        'resource' => 'Resource',
        'targetRegistry' => 'TargetRegistry',
        'userVpc' => 'UserVpc',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (null !== $this->buildConfig) {
            $this->buildConfig->validate();
        }
        if (null !== $this->image) {
            $this->image->validate();
        }
        if (\is_array($this->imageBuildJobTags)) {
            Model::validateArray($this->imageBuildJobTags);
        }
        if (null !== $this->resource) {
            $this->resource->validate();
        }
        if (null !== $this->targetRegistry) {
            $this->targetRegistry->validate();
        }
        if (null !== $this->userVpc) {
            $this->userVpc->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessibility) {
            $res['Accessibility'] = $this->accessibility;
        }

        if (null !== $this->buildConfig) {
            $res['BuildConfig'] = null !== $this->buildConfig ? $this->buildConfig->toArray($noStream) : $this->buildConfig;
        }

        if (null !== $this->creator) {
            $res['Creator'] = $this->creator;
        }

        if (null !== $this->gmtCreateTime) {
            $res['GmtCreateTime'] = $this->gmtCreateTime;
        }

        if (null !== $this->gmtModifiedTime) {
            $res['GmtModifiedTime'] = $this->gmtModifiedTime;
        }

        if (null !== $this->image) {
            $res['Image'] = null !== $this->image ? $this->image->toArray($noStream) : $this->image;
        }

        if (null !== $this->imageBuildId) {
            $res['ImageBuildId'] = $this->imageBuildId;
        }

        if (null !== $this->imageBuildJobId) {
            $res['ImageBuildJobId'] = $this->imageBuildJobId;
        }

        if (null !== $this->imageBuildJobName) {
            $res['ImageBuildJobName'] = $this->imageBuildJobName;
        }

        if (null !== $this->imageBuildJobTags) {
            if (\is_array($this->imageBuildJobTags)) {
                $res['ImageBuildJobTags'] = [];
                foreach ($this->imageBuildJobTags as $key1 => $value1) {
                    $res['ImageBuildJobTags'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->imageId) {
            $res['ImageId'] = $this->imageId;
        }

        if (null !== $this->overwriteImageTag) {
            $res['OverwriteImageTag'] = $this->overwriteImageTag;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->resource) {
            $res['Resource'] = null !== $this->resource ? $this->resource->toArray($noStream) : $this->resource;
        }

        if (null !== $this->targetRegistry) {
            $res['TargetRegistry'] = null !== $this->targetRegistry ? $this->targetRegistry->toArray($noStream) : $this->targetRegistry;
        }

        if (null !== $this->userVpc) {
            $res['UserVpc'] = null !== $this->userVpc ? $this->userVpc->toArray($noStream) : $this->userVpc;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['Accessibility'])) {
            $model->accessibility = $map['Accessibility'];
        }

        if (isset($map['BuildConfig'])) {
            $model->buildConfig = buildConfig::fromMap($map['BuildConfig']);
        }

        if (isset($map['Creator'])) {
            $model->creator = $map['Creator'];
        }

        if (isset($map['GmtCreateTime'])) {
            $model->gmtCreateTime = $map['GmtCreateTime'];
        }

        if (isset($map['GmtModifiedTime'])) {
            $model->gmtModifiedTime = $map['GmtModifiedTime'];
        }

        if (isset($map['Image'])) {
            $model->image = image::fromMap($map['Image']);
        }

        if (isset($map['ImageBuildId'])) {
            $model->imageBuildId = $map['ImageBuildId'];
        }

        if (isset($map['ImageBuildJobId'])) {
            $model->imageBuildJobId = $map['ImageBuildJobId'];
        }

        if (isset($map['ImageBuildJobName'])) {
            $model->imageBuildJobName = $map['ImageBuildJobName'];
        }

        if (isset($map['ImageBuildJobTags'])) {
            if (!empty($map['ImageBuildJobTags'])) {
                $model->imageBuildJobTags = [];
                foreach ($map['ImageBuildJobTags'] as $key1 => $value1) {
                    $model->imageBuildJobTags[$key1] = $value1;
                }
            }
        }

        if (isset($map['ImageId'])) {
            $model->imageId = $map['ImageId'];
        }

        if (isset($map['OverwriteImageTag'])) {
            $model->overwriteImageTag = $map['OverwriteImageTag'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Resource'])) {
            $model->resource = resource::fromMap($map['Resource']);
        }

        if (isset($map['TargetRegistry'])) {
            $model->targetRegistry = targetRegistry::fromMap($map['TargetRegistry']);
        }

        if (isset($map['UserVpc'])) {
            $model->userVpc = userVpc::fromMap($map['UserVpc']);
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
