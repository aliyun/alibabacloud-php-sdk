<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateSatelliteExtensionResponseBody\extension;

class UpdateSatelliteExtensionResponseBody extends Model
{
    /**
     * @var int
     */
    public $configRevision;

    /**
     * @var extension
     */
    public $extension;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'configRevision' => 'configRevision',
        'extension' => 'extension',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (null !== $this->extension) {
            $this->extension->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->configRevision) {
            $res['configRevision'] = $this->configRevision;
        }

        if (null !== $this->extension) {
            $res['extension'] = null !== $this->extension ? $this->extension->toArray($noStream) : $this->extension;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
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
        if (isset($map['configRevision'])) {
            $model->configRevision = $map['configRevision'];
        }

        if (isset($map['extension'])) {
            $model->extension = extension::fromMap($map['extension']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
