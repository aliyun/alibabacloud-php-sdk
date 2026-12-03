<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetReportResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetReportResponseBody\data\taskRef;

class data extends Model
{
    /**
     * @var string
     */
    public $availability;

    /**
     * @var string
     */
    public $digest;

    /**
     * @var mixed[]
     */
    public $payload;

    /**
     * @var string
     */
    public $publishedAt;

    /**
     * @var string
     */
    public $reasonCode;

    /**
     * @var string
     */
    public $reportId;

    /**
     * @var string
     */
    public $reportType;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var int
     */
    public $schemaVersion;

    /**
     * @var taskRef
     */
    public $taskRef;
    protected $_name = [
        'availability' => 'Availability',
        'digest' => 'Digest',
        'payload' => 'Payload',
        'publishedAt' => 'PublishedAt',
        'reasonCode' => 'ReasonCode',
        'reportId' => 'ReportId',
        'reportType' => 'ReportType',
        'revision' => 'Revision',
        'schemaVersion' => 'SchemaVersion',
        'taskRef' => 'TaskRef',
    ];

    public function validate()
    {
        if (\is_array($this->payload)) {
            Model::validateArray($this->payload);
        }
        if (null !== $this->taskRef) {
            $this->taskRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availability) {
            $res['Availability'] = $this->availability;
        }

        if (null !== $this->digest) {
            $res['Digest'] = $this->digest;
        }

        if (null !== $this->payload) {
            if (\is_array($this->payload)) {
                $res['Payload'] = [];
                foreach ($this->payload as $key1 => $value1) {
                    $res['Payload'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->publishedAt) {
            $res['PublishedAt'] = $this->publishedAt;
        }

        if (null !== $this->reasonCode) {
            $res['ReasonCode'] = $this->reasonCode;
        }

        if (null !== $this->reportId) {
            $res['ReportId'] = $this->reportId;
        }

        if (null !== $this->reportType) {
            $res['ReportType'] = $this->reportType;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->schemaVersion) {
            $res['SchemaVersion'] = $this->schemaVersion;
        }

        if (null !== $this->taskRef) {
            $res['TaskRef'] = null !== $this->taskRef ? $this->taskRef->toArray($noStream) : $this->taskRef;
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
        if (isset($map['Availability'])) {
            $model->availability = $map['Availability'];
        }

        if (isset($map['Digest'])) {
            $model->digest = $map['Digest'];
        }

        if (isset($map['Payload'])) {
            if (!empty($map['Payload'])) {
                $model->payload = [];
                foreach ($map['Payload'] as $key1 => $value1) {
                    $model->payload[$key1] = $value1;
                }
            }
        }

        if (isset($map['PublishedAt'])) {
            $model->publishedAt = $map['PublishedAt'];
        }

        if (isset($map['ReasonCode'])) {
            $model->reasonCode = $map['ReasonCode'];
        }

        if (isset($map['ReportId'])) {
            $model->reportId = $map['ReportId'];
        }

        if (isset($map['ReportType'])) {
            $model->reportType = $map['ReportType'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['SchemaVersion'])) {
            $model->schemaVersion = $map['SchemaVersion'];
        }

        if (isset($map['TaskRef'])) {
            $model->taskRef = taskRef::fromMap($map['TaskRef']);
        }

        return $model;
    }
}
