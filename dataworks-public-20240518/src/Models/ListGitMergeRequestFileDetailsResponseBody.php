<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestFileDetailsResponseBody\fileDetails;

class ListGitMergeRequestFileDetailsResponseBody extends Model
{
    /**
     * @var fileDetails[]
     */
    public $fileDetails;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'fileDetails' => 'FileDetails',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->fileDetails)) {
            Model::validateArray($this->fileDetails);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileDetails) {
            if (\is_array($this->fileDetails)) {
                $res['FileDetails'] = [];
                $n1 = 0;
                foreach ($this->fileDetails as $item1) {
                    $res['FileDetails'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['FileDetails'])) {
            if (!empty($map['FileDetails'])) {
                $model->fileDetails = [];
                $n1 = 0;
                foreach ($map['FileDetails'] as $item1) {
                    $model->fileDetails[$n1] = fileDetails::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
