<?php

class Measurements
{

    ### Measurement variables

    public $id;
    public $code;
    public $sampleTypeId;
    public $samplingPoint;
    public $measuredAt;
    public $measuredBy;
    public $notes;
    public $createdAt;
    public $updatedAt;
    public $sampleTypeName;
    public $sampleTypeCode;
    public $measuredByFirstName;
    public $measuredByLastName;


    ### Create new measurement
    public static function createMeasurement($db, $params)
    {

        return $db->query(
            'INSERT INTO measurements (code, sample_type_id, sampling_point, measured_at, measured_by, notes)
             VALUES (:code, :sampleTypeId, :samplingPoint, :measuredAt, :measuredBy, :notes)',
            [
                'code' => $params['code'],
                'sampleTypeId' => $params['sample_type_id'],
                'samplingPoint' => $params['sampling_point'],
                'measuredAt' => $params['measured_at'],
                'measuredBy' => $params['measured_by'],
                'notes' => $params['notes']
            ]
        );
    }

    ### Save one measured value with the limits used at that time
    public static function createMeasurementValue($db, $params)
    {

        return $db->query(
            'INSERT INTO measurement_values (measurement_id, parameter_id, value, required, minimum, maximum, measurement_unit)
             VALUES (:measurementId, :parameterId, :value, :required, :minimum, :maximum, :measurementUnit)',
            [
                'measurementId' => $params['measurement_id'],
                'parameterId' => $params['parameter_id'],
                'value' => $params['value'],
                'required' => $params['required'],
                'minimum' => $params['minimum'],
                'maximum' => $params['maximum'],
                'measurementUnit' => $params['measurement_unit']
            ]
        );
    }

    ### After insert, write the record code from the new id
    public static function setMeasurementCode($db, $id, $code)
    {

        return $db->query(
            'UPDATE measurements SET code = :code WHERE id = :id',
            [
                'code' => $code,
                'id' => $id
            ]
        );
    }

    ### Fetch all measurements, newest first
    public function getAllMeasurements($db)
    {

        $measurements = $db->query("
            SELECT
                m.*,
                st.name AS sample_type_name,
                st.short_code AS sample_type_code,
                u.first_name AS measured_by_first_name,
                u.last_name AS measured_by_last_name
            FROM measurements m
            INNER JOIN sample_types st
                ON st.id = m.sample_type_id
            INNER JOIN users u
                ON u.id = m.measured_by
            ORDER BY m.measured_at DESC, m.id DESC
        ")->get();

        return $measurements;
    }

    ### Fetch one measurement
    public function getMeasurement($db, $id)
    {

        if (!isset($id) || $id === '' || !ctype_digit((string) $id)) {
            abort();
        }

        $measurement = $db->query("
            SELECT
                m.*,
                st.name AS sample_type_name,
                st.short_code AS sample_type_code,
                u.first_name AS measured_by_first_name,
                u.last_name AS measured_by_last_name
            FROM measurements m
            INNER JOIN sample_types st
                ON st.id = m.sample_type_id
            INNER JOIN users u
                ON u.id = m.measured_by
            WHERE m.id = :id
        ", [
            'id' => (int) $id
        ])->findOrFail();

        $this->id = $measurement['id'];
        $this->code = $measurement['code'];
        $this->sampleTypeId = $measurement['sample_type_id'];
        $this->samplingPoint = $measurement['sampling_point'];
        $this->measuredAt = $measurement['measured_at'];
        $this->measuredBy = $measurement['measured_by'];
        $this->notes = $measurement['notes'];
        $this->createdAt = $measurement['created_at'];
        $this->updatedAt = $measurement['updated_at'];
        $this->sampleTypeName = $measurement['sample_type_name'];
        $this->sampleTypeCode = $measurement['sample_type_code'];
        $this->measuredByFirstName = $measurement['measured_by_first_name'];
        $this->measuredByLastName = $measurement['measured_by_last_name'];
    }

    ### Fetch values for one measurement
    public static function getMeasurementValues($db, $measurementId)
    {

        return $db->query("
            SELECT
                mv.*,
                p.name,
                p.short_code
            FROM measurement_values mv
            INNER JOIN parameters p
                ON p.id = mv.parameter_id
            WHERE mv.measurement_id = :measurementId
        ", [
            'measurementId' => (int) $measurementId
        ])->get();
    }

    ### Filter measurements
    public static function filterMeasurements($db, $params)
    {

        $sql = "
            SELECT
                m.*,
                st.name AS sample_type_name,
                st.short_code AS sample_type_code,
                u.first_name AS measured_by_first_name,
                u.last_name AS measured_by_last_name
            FROM measurements m
            INNER JOIN sample_types st
                ON st.id = m.sample_type_id
            INNER JOIN users u
                ON u.id = m.measured_by
            WHERE 1=1
        ";

        ### Only bind the filter fields that this query actually uses
        $queryParams = [];

        if (!empty($params['q'])) {

            $sql = $sql . " AND (m.code LIKE :q OR m.sampling_point LIKE :q OR u.first_name LIKE :q OR u.last_name LIKE :q)";
            $q = trim($params['q']);
            $queryParams['q'] = "%{$q}%";
        }

        if (!empty($params['sample_type_id']) && !($params['sample_type_id'] == 'all')) {

            $sql = $sql . ' AND m.sample_type_id = :sample_type_id';
            $queryParams['sample_type_id'] = (int) $params['sample_type_id'];
        }

        $sql = $sql . " ORDER BY m.measured_at DESC, m.id DESC";

        $measurements = $db->query($sql, $queryParams);

        return $measurements;
    }

    ### Compare one value with the limits saved on the record
    public static function resultStatus($value, $minimum, $maximum)
    {

        $hasMinimum = $minimum !== null && $minimum !== '';
        $hasMaximum = $maximum !== null && $maximum !== '';

        if (!$hasMinimum && !$hasMaximum) {
            return 'noeval';
        }

        if ($hasMinimum && $value < $minimum) {
            return 'below';
        }

        if ($hasMaximum && $value > $maximum) {
            return 'above';
        }

        return 'within';
    }
}
