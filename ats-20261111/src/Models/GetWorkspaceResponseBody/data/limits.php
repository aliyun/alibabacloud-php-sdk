<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data;

use AlibabaCloud\Dara\Model;

class limits extends Model
{
    /**
     * @var int
     */
    public $maxInputCharacters;

    /**
     * @var int
     */
    public $maxResponseBytes;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var int
     */
    public $streamMaxSeconds;
    protected $_name = [
        'maxInputCharacters' => 'MaxInputCharacters',
        'maxResponseBytes' => 'MaxResponseBytes',
        'maxResults' => 'MaxResults',
        'streamMaxSeconds' => 'StreamMaxSeconds',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxInputCharacters) {
            $res['MaxInputCharacters'] = $this->maxInputCharacters;
        }

        if (null !== $this->maxResponseBytes) {
            $res['MaxResponseBytes'] = $this->maxResponseBytes;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->streamMaxSeconds) {
            $res['StreamMaxSeconds'] = $this->streamMaxSeconds;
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
        if (isset($map['MaxInputCharacters'])) {
            $model->maxInputCharacters = $map['MaxInputCharacters'];
        }

        if (isset($map['MaxResponseBytes'])) {
            $model->maxResponseBytes = $map['MaxResponseBytes'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['StreamMaxSeconds'])) {
            $model->streamMaxSeconds = $map['StreamMaxSeconds'];
        }

        return $model;
    }
}
