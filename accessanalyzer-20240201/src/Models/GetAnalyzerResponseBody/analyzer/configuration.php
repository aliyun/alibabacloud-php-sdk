<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody\analyzer;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody\analyzer\configuration\overPrivilegedConfiguration;

class configuration extends Model
{
    /**
     * @var overPrivilegedConfiguration
     */
    public $overPrivilegedConfiguration;
    protected $_name = [
        'overPrivilegedConfiguration' => 'OverPrivilegedConfiguration',
    ];

    public function validate()
    {
        if (null !== $this->overPrivilegedConfiguration) {
            $this->overPrivilegedConfiguration->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->overPrivilegedConfiguration) {
            $res['OverPrivilegedConfiguration'] = null !== $this->overPrivilegedConfiguration ? $this->overPrivilegedConfiguration->toArray($noStream) : $this->overPrivilegedConfiguration;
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
        if (isset($map['OverPrivilegedConfiguration'])) {
            $model->overPrivilegedConfiguration = overPrivilegedConfiguration::fromMap($map['OverPrivilegedConfiguration']);
        }

        return $model;
    }
}
