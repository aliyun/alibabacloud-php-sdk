<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\CreateAnalyzerRequest\configuration;

class CreateAnalyzerRequest extends Model
{
    /**
     * @var string
     */
    public $analyzerName;

    /**
     * @var configuration
     */
    public $configuration;

    /**
     * @var string
     */
    public $scope;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'analyzerName' => 'AnalyzerName',
        'configuration' => 'Configuration',
        'scope' => 'Scope',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (null !== $this->configuration) {
            $this->configuration->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzerName) {
            $res['AnalyzerName'] = $this->analyzerName;
        }

        if (null !== $this->configuration) {
            $res['Configuration'] = null !== $this->configuration ? $this->configuration->toArray($noStream) : $this->configuration;
        }

        if (null !== $this->scope) {
            $res['Scope'] = $this->scope;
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
        if (isset($map['AnalyzerName'])) {
            $model->analyzerName = $map['AnalyzerName'];
        }

        if (isset($map['Configuration'])) {
            $model->configuration = configuration::fromMap($map['Configuration']);
        }

        if (isset($map['Scope'])) {
            $model->scope = $map['Scope'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
