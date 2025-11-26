<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// modelo student
use App\Models\Student;
//para validaciones
use Illuminate\Support\Facades\Validator;

class studenController extends Controller
{
    // listar 
    public function index()
    {
        $students = Student::all();

        if ($students->isEmpty()) {
            $data = [
                'message' => 'No se encontraron  estudiantes registrados',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json($students, 200);
    }

    //crear (store)
    public function crear(Request $request)
    {
        
        $validator = validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:student',
            'phone' => 'required|string|max:20',
            'language' => 'required|string|max:50',
        ]);

        if($validator->fails()){
            $data = [ 
                'message' => 'Error de validacion',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }
        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language,
        ]);

        if(!$student){
            $data = [
                'message' => 'Error al crear el estudiante',
                'status' => 500
            ];
            return response()->json($data, 500);
        }
        $data = [
            'message' => 'Estudiante creado exitosamente',
            'student' => $student,
            'status' => 201
        ];
        return response()->json($data, 201);
    }

    // mostrar un estudiante (show)
    public function show($id)
    {
        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }
        $data = [
            'student' => $student,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    // eliminar un estudiante (destroy)
    public function destroy($id)
    {
        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }
        $student->delete();

        $data = [
            'message' => 'Estudiante eliminado exitosamente',
            'status' => 200
        ];
        return response()->json($data, 200);
    }


    // actualizar un estudiante (update)

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }
        // lógica de actualización aquí
        $validator = validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:student,email',
            'phone' => 'required|digits:10',
            'language' => 'required|string|max:50',
        ]);

        if($validator->fails()){
            $data = [ 
                'message' => 'Error de validacion',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->language = $request->language;

        $student->save();

        $data = [
            'message' => 'Estudiante actualizado exitosamente',
            'student' => $student,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    // actualizar parcialmente un estudiante (updatePartial)
    public function updatePartial(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        // lógica de actualización parcial aquí

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'email' => 'string|email|max:255|unique:student,email',
            'phone' => 'digits:10',
            'language' => 'string|max:50',
        ]);
        if ($validator->fails()) {
            $data = [
                'message' => 'Error de validación',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        if ($request->has('name')) {
            $student->name = $request->name;
        }

        if ($request->has('email')) {
            $student->email = $request->email;
        }

        if ($request->has('phone')) {
            $student->phone = $request->phone;
        }

        if ($request->has('language')) {
            $student->language = $request->language;
        }

        $student ->save();

        $data = [
            'message' => 'Estudiante actualizado  exitosamente',
            'student' => $student,
            'status' => 200
        ];

        return response()->json($data, 200);
    }
}
