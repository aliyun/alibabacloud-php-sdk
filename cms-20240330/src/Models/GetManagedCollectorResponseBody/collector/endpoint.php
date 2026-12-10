<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector;

use AlibabaCloud\Dara\Model;

class endpoint extends Model
{
    /**
     * @var string
     */
    public $host;

    /**
     * @var int[]
     */
    public $ports;

    /**
     * @var string
     */
    public $tlsServerName;
    protected $_name = [
        'host' => 'host',
        'ports' => 'ports',
        'tlsServerName' => 'tlsServerName',
    ];

    public function validate()
    {
        if (\is_array($this->ports)) {
            Model::validateArray($this->ports);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->host) {
            $res['host'] = $this->host;
        }

        if (null !== $this->ports) {
            if (\is_array($this->ports)) {
                $res['ports'] = [];
                foreach ($this->ports as $key1 => $value1) {
                    $res['ports'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->tlsServerName) {
            $res['tlsServerName'] = $this->tlsServerName;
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
        if (isset($map['host'])) {
            $model->host = $map['host'];
        }

        if (isset($map['ports'])) {
            if (!empty($map['ports'])) {
                $model->ports = [];
                foreach ($map['ports'] as $key1 => $value1) {
                    $model->ports[$key1] = $value1;
                }
            }
        }

        if (isset($map['tlsServerName'])) {
            $model->tlsServerName = $map['tlsServerName'];
        }

        return $model;
    }
}
