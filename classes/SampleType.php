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

    public static function getAllSampleTypes($db)
    {

        $sampleTypes = $db->query('SELECT * from sample_types')->get();

        return $sampleTypes;
    }

    public static function  bulkEditSampleType($db, $params)
    {

        #dd($params);

        if ($params['active'] === 1) {

            $isActive = 0;

            return $db->query('UPDATE sample_types SET active = :active WHERE id = :id', [
                'active' => $isActive,
                'id' => $params['id']
            ]);
        } elseif ($params['active'] === 0) {

            $isActive = 1;

            return $db->query('UPDATE sample_types SET active = :active WHERE id = :id', [
                'active' => $isActive,
                'id' => $params['id']
            ]);
        }
    }
}
