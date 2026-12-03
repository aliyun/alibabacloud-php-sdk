<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateSatelliteResponseBody\satellite;

class UpdateSatelliteResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var satellite
     */
    public $satellite;
    protected $_name = [
        'requestId' => 'requestId',
        'satellite' => 'satellite',
    ];

    public function validate()
    {
        if (null !== $this->satellite) {
            $this->satellite->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->satellite) {
            $res['satellite'] = null !== $this->satellite ? $this->satellite->toArray($noStream) : $this->satellite;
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
        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['satellite'])) {
            $model->satellite = satellite::fromMap($map['satellite']);
        }

        return $model;
    }
}
