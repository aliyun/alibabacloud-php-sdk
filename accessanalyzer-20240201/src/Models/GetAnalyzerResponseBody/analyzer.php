<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody\analyzer\analyzerError;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody\analyzer\configuration;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody\analyzer\lastAnalyzedResource;

class analyzer extends Model
{
    /**
     * @var analyzerError
     */
    public $analyzerError;

    /**
     * @var string
     */
    public $arn;

    /**
     * @var configuration
     */
    public $configuration;

    /**
     * @var string
     */
    public $createdTime;

    /**
     * @var lastAnalyzedResource
     */
    public $lastAnalyzedResource;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $scope;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'analyzerError' => 'AnalyzerError',
        'arn' => 'Arn',
        'configuration' => 'Configuration',
        'createdTime' => 'CreatedTime',
        'lastAnalyzedResource' => 'LastAnalyzedResource',
        'name' => 'Name',
        'scope' => 'Scope',
        'status' => 'Status',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (null !== $this->analyzerError) {
            $this->analyzerError->validate();
        }
        if (null !== $this->configuration) {
            $this->configuration->validate();
        }
        if (null !== $this->lastAnalyzedResource) {
            $this->lastAnalyzedResource->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzerError) {
            $res['AnalyzerError'] = null !== $this->analyzerError ? $this->analyzerError->toArray($noStream) : $this->analyzerError;
        }

        if (null !== $this->arn) {
            $res['Arn'] = $this->arn;
        }

        if (null !== $this->configuration) {
            $res['Configuration'] = null !== $this->configuration ? $this->configuration->toArray($noStream) : $this->configuration;
        }

        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->lastAnalyzedResource) {
            $res['LastAnalyzedResource'] = null !== $this->lastAnalyzedResource ? $this->lastAnalyzedResource->toArray($noStream) : $this->lastAnalyzedResource;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->scope) {
            $res['Scope'] = $this->scope;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['AnalyzerError'])) {
            $model->analyzerError = analyzerError::fromMap($map['AnalyzerError']);
        }

        if (isset($map['Arn'])) {
            $model->arn = $map['Arn'];
        }

        if (isset($map['Configuration'])) {
            $model->configuration = configuration::fromMap($map['Configuration']);
        }

        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['LastAnalyzedResource'])) {
            $model->lastAnalyzedResource = lastAnalyzedResource::fromMap($map['LastAnalyzedResource']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Scope'])) {
            $model->scope = $map['Scope'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
