<?php

class SampleType
{

    public static function createSampleType($db, $params)
    {

        return $db->query(
            'INSERT INTO sample_types (name, short_code, sampling_point, description, active) VALUES (:name, :shortCode, :samplingPoint, :description, :active)',
            [
                'name' => $params['name'],
                'shortCode' => $params['short_code'],
                'samplingPoint' => $params['sampling_point'],
                'description' => $params['description'],
                'active' => $params['active']
            ]
        );
    }

    public function getAllSampleTypes($db)
    {

        $sampleTypes = $db->query('SELECT * from sample_types')->get();

        return $sampleTypes;
    }
}
